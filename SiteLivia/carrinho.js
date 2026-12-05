let carrinho = JSON.parse(localStorage.getItem('ll_carrinho') || '[]');
let usuarioAtual = { logado: false };

function salvarCarrinho() {
  localStorage.setItem('ll_carrinho', JSON.stringify(carrinho));
  atualizarInterfaceCarrinho();
}

function formatarMoeda(valor) {
  return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function adicionarAoCarrinho(nome, preco, tamanho, abrirSacola = true) {
  if (!tamanho) {
    alert('Por favor, selecione um tamanho antes de continuar!');
    return;
  }

  const existente = carrinho.find(item => item.nome === nome && item.tamanho === tamanho);
  if (existente) {
    existente.quantidade += 1;
  } else {
    carrinho.push({ nome, preco: Number(preco), tamanho, quantidade: 1 });
  }

  salvarCarrinho();
  if (abrirSacola) {
    abrirModalCarrinho();
  }
}

function removerDoCarrinho(index) {
  carrinho.splice(index, 1);
  salvarCarrinho();
}

function abrirModalCarrinho() {
  const modal = document.getElementById('modal-carrinho');
  if (modal) modal.classList.remove('hidden');
}

function fecharModalCarrinho() {
  const modal = document.getElementById('modal-carrinho');
  if (modal) modal.classList.add('hidden');
}

function atualizarInterfaceCarrinho() {
  const badge = document.getElementById('carrinho-badge');
  const lista = document.getElementById('carrinho-lista');
  const totalEl = document.getElementById('carrinho-total');
  if (!badge || !lista || !totalEl) return;

  const totalItens = carrinho.reduce((acc, item) => acc + item.quantidade, 0);
  const valorTotal = carrinho.reduce((acc, item) => acc + item.preco * item.quantidade, 0);

  badge.textContent = totalItens;
  totalEl.textContent = formatarMoeda(valorTotal);

  if (carrinho.length === 0) {
    lista.innerHTML = `<p class="text-sm text-rosewood-800/70 text-center py-8">Sua sacola está vazia.</p>`;
    return;
  }

  lista.innerHTML = carrinho.map((item, idx) => `
    <div class="flex items-center justify-between gap-3 py-3 border-b border-blush-200">
      <div>
        <p class="font-serif text-base text-rosewood-900 leading-tight">${item.nome}</p>
        <p class="text-xs text-rosewood-800/70 mt-0.5">Tam: <strong>${item.tamanho}</strong> &bull; Qtd: ${item.quantidade}</p>
        <p class="text-xs font-semibold text-mauve-600 mt-0.5">${formatarMoeda(item.preco * item.quantidade)}</p>
      </div>
      <button onclick="removerDoCarrinho(${idx})" class="text-xs text-red-700 hover:underline">Remover</button>
    </div>
  `).join('');
}

async function finalizarCompra() {
  if (carrinho.length === 0) {
    alert('Adicione pelo menos uma peça à sacola antes de finalizar.');
    return;
  }

  if (!usuarioAtual.logado) {
    alert('Para finalizar a compra, faça login ou cadastre-se primeiro!');
    window.location.href = 'login.html';
    return;
  }

  try {
    const resp = await fetch('finalizar_pedido.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ itens: carrinho })
    });
    const res = await resp.json();

    if (res.sucesso) {
      alert(`Pedido #${res.id_pedido} realizado com sucesso! Obrigada por comprar na L&L Boutique.`);
      carrinho = [];
      salvarCarrinho();
      fecharModalCarrinho();
    } else if (res.erro === 'nao_logado') {
      alert('Sua sessão expirou. Faça login novamente.');
      window.location.href = 'login.html';
    } else {
      alert('Erro ao registrar pedido: ' + (res.erro || 'tente novamente'));
    }
  } catch (e) {
    alert('Erro de conexão com o servidor PHP.');
  }
}

document.addEventListener('DOMContentLoaded', async () => {
  try {
    const r = await fetch('usuario_logado.php', { cache: 'no-store' });
    usuarioAtual = await r.json();
    const nav = document.querySelector('header nav');
    if (nav && usuarioAtual.logado) {
      nav.querySelectorAll('a[href="login.html"], a[href="boutique.html"]').forEach(a => a.remove());
      const linkPerfil = document.createElement('a');
      linkPerfil.href = 'perfil.html';
      linkPerfil.className = 'text-mauve-600 font-semibold hover:underline';
      linkPerfil.textContent = `Meu Perfil (${usuarioAtual.nome.split(' ')[0]})`;
      nav.appendChild(linkPerfil);
    }
  } catch (e) {
    console.error('Erro ao verificar sessão:', e);
  }

  const wrapper = document.createElement('div');
  wrapper.innerHTML = `
    <button onclick="abrirModalCarrinho()"
      class="fixed bottom-6 right-6 z-40 rounded-full bg-mauve-600 hover:bg-rosewood-800 text-white px-5 py-3.5 shadow-lg flex items-center gap-2 text-xs uppercase tracking-wider font-medium transition-colors">
      <span>Sacola</span>
      <span id="carrinho-badge" class="bg-white text-mauve-600 font-bold rounded-full px-2 py-0.5 text-xs">0</span>
    </button>

    <div id="modal-carrinho" class="hidden fixed inset-0 z-50 bg-rosewood-900/40 flex justify-end">
      <div class="bg-white w-full max-w-md h-full flex flex-col p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-blush-200">
          <h2 class="font-serif text-2xl text-rosewood-900">Sua Sacola</h2>
          <button onclick="fecharModalCarrinho()" class="text-xs uppercase tracking-wider text-rosewood-800/70 hover:text-rosewood-900">Fechar ✕</button>
        </div>

        <div id="carrinho-lista" class="flex-1 overflow-y-auto my-2"></div>

        <div class="pt-4 border-t border-blush-200">
          <div class="flex justify-between items-center mb-4">
            <span class="text-xs uppercase tracking-wider text-rosewood-800/70">Total do Pedido</span>
            <span id="carrinho-total" class="font-serif text-2xl font-semibold text-mauve-600">R$ 0,00</span>
          </div>
          <button onclick="finalizarCompra()"
            class="w-full rounded-lg bg-mauve-600 hover:bg-rosewood-800 text-white text-xs uppercase tracking-widest font-medium py-3.5 transition-colors">
            Finalizar Compra
          </button>
        </div>
      </div>
    </div>
  `;
  document.body.appendChild(wrapper);
  atualizarInterfaceCarrinho();
});