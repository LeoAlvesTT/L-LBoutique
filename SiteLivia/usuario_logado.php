<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (isset($_SESSION['id_cliente'])) {
    echo json_encode([
        "logado" => true,
        "id_cliente" => $_SESSION['id_cliente'],
        "nome" => $_SESSION['nome_cliente']
    ]);
} else {
    echo json_encode(["logado" => false]);
}
?>