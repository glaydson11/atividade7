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
    <title>Login - My Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <?php if(isset($_SESSION['success_message'])): ?>
            <p class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></p>
            <?php unset($_SESSION['success_message']); // Limpa a mensagem após exibir ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_message'])): ?>
            <p class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></p>
            <?php unset($_SESSION['error_message']); // Limpa a mensagem após exibir ?>
        <?php elseif(isset($_GET['status']) && $_GET['status'] == 'sucesso'): // Mantém compatibilidade com o status antigo ?>
             <p class="success-message">Cadastro realizado com sucesso! Faça o login.</p>
        <?php endif; ?>
        <form action="validar_login.php" method="post">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="Seu e-mail">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required placeholder="Sua senha">
            <button type="submit">Entrar</button>
            <p>Não tem uma conta? <a href="cadastrar.php">Cadastre-se</a></p>
        </form>
    </div>
</body>
</html>