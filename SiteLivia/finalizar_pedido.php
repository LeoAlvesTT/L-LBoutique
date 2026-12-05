<?php
session_start();
require_once "conexao.php";
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id_cliente'])) {
    echo json_encode(["sucesso" => false, "erro" => "nao_logado"]);
    exit;
}

$dados = json_decode(file_get_contents("php://input"), true);
$itens = $dados['itens'] ?? [];

if (empty($itens)) {
    echo json_encode(["sucesso" => false, "erro" => "Carrinho vazio"]);
    exit;
}

$id_cliente = $_SESSION['id_cliente'];
$total = 0;
foreach ($itens as $item) {
    $total += floatval($item['preco']) * intval($item['quantidade']);
}

$stmt = $conn->prepare("INSERT INTO pedidos (id_cliente, status, total) VALUES (?, 'Confirmado', ?)");
$stmt->bind_param("id", $id_cliente, $total);

if ($stmt->execute()) {
    $id_pedido = $conn->insert_id;
    $stmt->close();

    $stmtItem = $conn->prepare("INSERT INTO itens_pedido (id_pedido, produto_nome, tamanho, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($itens as $item) {
        $nome = $item['nome'];
        $tamanho = $item['tamanho'];
        $qtd = intval($item['quantidade']);
        $preco = floatval($item['preco']);
        $subtotal = $preco * $qtd;

        $stmtItem->bind_param("issidd", $id_pedido, $nome, $tamanho, $qtd, $preco, $subtotal);
        $stmtItem->execute();
    }
    $stmtItem->close();

    echo json_encode(["sucesso" => true, "id_pedido" => $id_pedido]);
} else {
    echo json_encode(["sucesso" => false, "erro" => $conn->error]);
}

$conn->close();
?>