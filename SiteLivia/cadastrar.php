<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf      = trim($_POST['cpf'] ?? '');
    $cep      = trim($_POST['cep'] ?? '');
    $rua      = trim($_POST['rua'] ?? '');
    $numero   = trim($_POST['numero'] ?? '');
    $bairro   = trim($_POST['bairro'] ?? '');
    $cidade   = trim($_POST['cidade'] ?? '');
    $estado   = trim($_POST['estado'] ?? '');
    $senha    = $_POST['senha'] ?? '';

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO clientes (nome, email, telefone, cpf, cep, rua, numero, bairro, cidade, estado, senha) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $nome, $email, $telefone, $cpf, $cep, $rua, $numero, $bairro, $cidade, $estado, $senhaHash);

    if ($stmt->execute()) {
        echo "<script>
                alert('Cadastro realizado com sucesso! Faça seu login.');
                window.location.href = 'login.html';
              </script>";
    } else {
        if ($conn->errno === 1062) {
            echo "<script>
                    alert('Este e-mail já está cadastrado!');
                    window.history.back();
                  </script>";
        } else {
            echo "Erro ao cadastrar: " . $stmt->error;
        }
    }

    $stmt->close();
}
$conn->close();
?>