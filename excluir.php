<?php
session_start();
require "bd.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("ID inválido."); }

$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . mysqli_error($conn);
    header("Location: listar.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Usuário excluído com sucesso!";
    header("Location: listar.php");
    exit;
} else {
    $_SESSION['error_message'] = "Erro ao excluir: " . mysqli_stmt_error($stmt);
    header("Location: listar.php");
    exit;
}
?>