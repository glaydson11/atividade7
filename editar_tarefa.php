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

$sql = "SELECT id, titulo, descricao FROM tarefas WHERE id = ? AND usuario_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: dashboard.php");
    exit;
}
mysqli_stmt_bind_param($stmt, "ii", $id, $usuario_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tarefa = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$tarefa) {
    $_SESSION['error_message'] = "Tarefa não encontrada ou você não tem permissão para editá-la.";
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa - My Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Editar Tarefa</h2>
        <form action="salvar_tarefa.php" method="post">
            <input type="hidden" name="id" value="<?= (int)$tarefa['id'] ?>">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($tarefa['titulo']) ?>">
            <label for="descricao">Descrição (Opcional):</label>
            <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
            <button type="submit">Salvar Alterações</button>
            <a href="dashboard.php" class="cancel-link">Cancelar</a>
        </form>
    </div>
</body>
</html>