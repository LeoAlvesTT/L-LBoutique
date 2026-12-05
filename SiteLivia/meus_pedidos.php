<?php
session_start();
require_once "conexao.php";
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id_cliente'])) {
    echo json_encode(["logado" => false]);
    exit;
}

$id_cliente = $_SESSION['id_cliente'];

$stmtCliente = $conn->prepare("SELECT id_cliente, nome, email, telefone, cpf, cep, rua, numero, bairro, cidade, estado, data_cadastro FROM clientes WHERE id_cliente = ?");
$stmtCliente->bind_param("i", $id_cliente);
$stmtCliente->execute();
$cliente = $stmtCliente->get_result()->fetch_assoc();
$stmtCliente->close();

$stmtPedidos = $conn->prepare("SELECT id_pedido, data_pedido, status, total FROM pedidos WHERE id_cliente = ? ORDER BY id_pedido DESC");
$stmtPedidos->bind_param("i", $id_cliente);
$stmtPedidos->execute();
$resPedidos = $stmtPedidos->get_result();

$pedidos = [];
while ($p = $resPedidos->fetch_assoc()) {
    $id_pedido = $p['id_pedido'];

    $stmtItens = $conn->prepare("SELECT id_item, produto_nome, tamanho, quantidade, preco_unitario, subtotal FROM itens_pedido WHERE id_pedido = ?");
    $stmtItens->bind_param("i", $id_pedido);
    $stmtItens->execute();
    $resItens = $stmtItens->get_result();

    $itens = [];
    while ($item = $resItens->fetch_assoc()) {
        $itens[] = $item;
    }
    $stmtItens->close();

    $p['itens'] = $itens;
    $pedidos[] = $p;
}
$stmtPedidos->close();
$conn->close();

echo json_encode([
    "logado" => true,
    "cliente" => $cliente,
    "pedidos" => $pedidos
]);
?>