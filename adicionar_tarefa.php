<?php require 'verifica_login.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Tarefa - My Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Adicionar Nova Tarefa</h2>
        <form action="salvar_tarefa.php" method="post">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo" required placeholder="O que precisa ser feito?">
            <label for="descricao">Descrição (Opcional):</label>
            <textarea id="descricao" name="descricao" rows="4" placeholder="Detalhes da tarefa..."></textarea>
            <button type="submit">Salvar Tarefa</button>
            <a href="dashboard.php" class="cancel-link">Cancelar</a>
        </form>
    </div>
</body>
</html>