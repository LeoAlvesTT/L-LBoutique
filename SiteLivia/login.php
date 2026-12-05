<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $conn->prepare("SELECT id_cliente, nome, senha FROM clientes WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($cliente = $resultado->fetch_assoc()) {
        if (password_verify($senha, $cliente['senha'])) {
            $_SESSION['id_cliente'] = $cliente['id_cliente'];
            $_SESSION['nome_cliente'] = $cliente['nome'];

            echo "<script>
                    alert('Bem-vinda de volta, " . addslashes($cliente['nome']) . "!');
                    window.location.href = 'produtos.html';
                  </script>";
            exit;
        }
    }

    echo "<script>
            alert('E-mail ou senha incorretos!');
            window.history.back();
          </script>";

    $stmt->close();
}
$conn->close();
?>