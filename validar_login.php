<?php
session_start();
require "bd.php"; // Conexão para usuários

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Acesso negado.";
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

// Validação de campos
if (empty($email) || empty($senha)) {
    $_SESSION['error_message'] = "Por favor, preencha e-mail e senha.";
    header("Location: login.php");
    exit;
}


$sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: login.php");
    exit;
}
if ($usuario && password_verify($senha, $usuario['senha'])) {
    // Login bem-sucedido
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("Location: dashboard.php");
    exit;
} else {
    // Falha no login
    $_SESSION['error_message'] = "E-mail ou senha inválidos.";
    header("Location: login.php");
}

$stmt->close();
$conn->close();
?>