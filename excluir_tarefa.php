<?php
require 'verifica_login.php';
require 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuario_id = $_SESSION['usuario_id'];

if (!$id) {
    $_SESSION['error_message'] = "ID da tarefa inválido.";
    header("Location: dashboard.php");
    exit;
}

// A verificação do usuario_id garante que um usuário não possa excluir a tarefa de outro
$sql = "DELETE FROM tarefas WHERE id = ? AND usuario_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: dashboard.php");
    exit;
}
mysqli_stmt_bind_param($stmt, "ii", $id, $usuario_id);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Tarefa excluída com sucesso!";
    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['error_message'] = "Erro ao excluir a tarefa: " . mysqli_stmt_error($stmt);
    header("Location: dashboard.php");
    exit;
}