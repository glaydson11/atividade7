<?php
session_start();
require "bd.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error_message'] = "ID de usuário inválido.";
    header("Location: listar.php");
    exit;
}

$sql = "SELECT id, nome, email FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error_message'] = "Erro ao preparar a declaração: " . $conn->error;
    header("Location: listar.php");
    exit;
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($res);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$usuario) {
    $_SESSION['error_message'] = "Usuário não encontrado.";
    header("Location: listar.php");
    exit;
}

?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar usuário</title>
<link rel="stylesheet" href="style4.css">
<link rel="icon" href="/conexao/src/favicons/icon.ico">
</head>
<body>

<h2>Editar usuário #<?=(int)$usuario['id']?></h2>

<form method="post" action="salvar.php">
<input type="hidden" name="id" value="<?=(int)$usuario['id']?>">

<label>Nome:</label><br>
<input type="text" name="nome" value="<?=htmlspecialchars($usuario['nome'])?>" required><br><br>

<label>E-mail:</label><br>
<input type="email" name="email" value="<?=htmlspecialchars($usuario['email'])?>" required><br><br>

<button type="submit">Salvar</button>
<a href="listar.php">Cancelar</a>

</form>
</body>
</html>