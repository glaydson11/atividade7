<?php
require 'verifica_login.php';
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Acesso negado.";
    header("Location: dashboard.php");
    exit;
}


$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');
$usuario_id = $_SESSION['usuario_id'];

$status_permitidos = ['Pendente', 'Em Andamento', 'Concluída'];

if (!$id || !in_array($status, $status_permitidos)) {
    $_SESSION['error_message'] = "Dados inválidos para a atualização do status.";
    header("Location: dashboard.php");
    exit;
}

$sql = "UPDATE tarefas SET status = ? WHERE id = ? AND usuario_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: dashboard.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "sii", $status, $id, $usuario_id);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Status da tarefa atualizado com sucesso!";
    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['error_message'] = "Erro ao atualizar status: " . mysqli_stmt_error($stmt);
    header("Location: dashboard.php");
    exit;
}