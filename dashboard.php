<?php
require 'verifica_login.php';
require 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT id, titulo, descricao, status FROM tarefas WHERE usuario_id = ? ORDER BY data_criacao DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();

$tarefas = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - My Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My Task Manager</h1>
            <p>Bem-vindo(a), <?= htmlspecialchars($_SESSION['usuario_nome']) ?>! | <a href="logout.php">Sair</a></p>
            <?php if (isset($_SESSION['success_message'])): ?>
                <p class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></p>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <p class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></p>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

        </header>

        <main>
            <h2>Suas Tarefas</h2>
            <a href="adicionar_tarefa.php" class="btn-add">Adicionar Nova Tarefa</a>

            <?php if (empty($tarefas)): ?>
                <p>Você ainda não tem tarefas cadastradas.</p>
            <?php else: ?>
                <table class="task-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tarefas as $tarefa): ?>
                        <tr>
                            <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
                            <td>
                                <form action="mudar_status.php" method="post" style="display: inline;">
                                    <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="Pendente" <?= $tarefa['status'] == 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                                        <option value="Em Andamento" <?= $tarefa['status'] == 'Em Andamento' ? 'selected' : '' ?>>Em Andamento</option>
                                        <option value="Concluída" <?= $tarefa['status'] == 'Concluída' ? 'selected' : '' ?>>Concluída</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <a href="editar_tarefa.php?id=<?= $tarefa['id'] ?>">Editar</a> |
                                <a href="excluir_tarefa.php?id=<?= $tarefa['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>