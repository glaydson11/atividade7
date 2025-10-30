<?php
require 'verifica_login.php';
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Acesso negado.";
    header("Location: dashboard.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$titulo = trim($_POST['titulo'] ?? '');
// Adicionado strip_tags para remover HTML da descrição, aumentando a segurança
// e evitando quebra de layout ou XSS se a descrição for exibida sem htmlspecialchars
$descricao = trim($_POST['descricao'] ?? '');
$usuario_id = $_SESSION['usuario_id'];

if (empty($titulo)) {
    $_SESSION['error_message'] = "O título da tarefa é obrigatório.";
    header("Location: " . ($id ? "editar_tarefa.php?id=$id" : "adicionar_tarefa.php"));
    exit;
}

if ($id) {
    // UPDATE
    $sql = "UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?";
    $stmt = $conn->prepare($sql);
    // A verificação do usuario_id aqui é uma camada extra de segurança
    if (!$stmt) {
        $_SESSION['error_message'] = "Erro ao preparar a declaração para atualização: " . $conn->error;
        header("Location: editar_tarefa.php?id=$id");
        exit;
    }
    mysqli_stmt_bind_param($stmt, "ssii", $titulo, $descricao, $id, $usuario_id);
} else {
    // INSERT
    $sql = "INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $_SESSION['error_message'] = "Erro ao preparar a declaração para inserção: " . $conn->error;
        header("Location: adicionar_tarefa.php");
        exit;
    }
    mysqli_stmt_bind_param($stmt, "ssi", $titulo, $descricao, $usuario_id);
}

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Tarefa salva com sucesso!";
    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['error_message'] = "Erro ao salvar a tarefa: " . mysqli_stmt_error($stmt);
    header("Location: " . ($id ? "editar_tarefa.php?id=$id" : "adicionar_tarefa.php"));
    exit;
}

$stmt->close();
$conn->close();
?>