<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - My Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Criar Conta</h2>
        <?php if(isset($_SESSION['success_message'])): ?>
            <p class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></p>
            <?php unset($_SESSION['success_message']); // Limpa a mensagem após exibir ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_message'])): ?>
            <p class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></p>
            <?php unset($_SESSION['error_message']); // Limpa a mensagem após exibir ?>
        <?php endif; ?>

        <form action="salvar_usuario.php" method="post">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="Digite seu e-mail">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required placeholder="Crie uma senha">
            <button type="submit">Cadastrar</button>
            <p>Já tem uma conta? <a href="login.php">Faça login</a></p>
        </form>
    </div>
</body>
</html>