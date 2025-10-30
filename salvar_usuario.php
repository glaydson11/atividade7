<?php
session_start(); // Inicia a sessão para mensagens
require "bd.php"; // Conexão para usuários

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Acesso negado.";
    header("Location: cadastrar.php");
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

// Validação de campos
if (empty($nome) || empty($email) || empty($senha)) {
    $_SESSION['error_message'] = "Por favor, preencha todos os campos.";
    header("Location: cadastrar.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = "Formato de e-mail inválido.";
    header("Location: cadastrar.php");
    exit;
}

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: cadastrar.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha_hash);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Cadastro realizado com sucesso! Faça o login.";
    header("Location: login.php");
} else {
    $_SESSION['error_message'] = "Erro ao cadastrar: " . $stmt->error;
    header("Location: cadastrar.php");
}

$stmt->close();
$conn->close();
?>