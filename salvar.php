<?php
session_start(); // Inicia a sessão para mensagens
require "bd.php";

$id = (int)($_POST["id"] ?? 0); // se vier >0, é edição
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");

// validações simples
if ($nome === "" || $email === "") {
    $_SESSION['error_message'] = "Por favor, preencha nome e e-mail.";
    header("Location: " . ($id > 0 ? "editar.php?id=$id" : "form.html")); // Redireciona para o formulário correto
    exit;
}

if ($id > 0) {
    // UPDATE
    $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        $_SESSION['error_message'] = "Erro ao preparar a declaração para atualização: " . mysqli_error($conn);
        header("Location: editar.php?id=$id");
        exit;
    }

    mysqli_stmt_bind_param($stmt, "ssi", $nome, $email, $id);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    if ($ok) {
        $_SESSION['success_message'] = "Usuário atualizado com sucesso!";
        header("Location: listar.php"); // PRG: evita re-envio do form
        exit;
    } else {
        $_SESSION['error_message'] = "Erro ao atualizar: " . mysqli_stmt_error($stmt);
        header("Location: editar.php?id=$id");
        exit;
    }
} else {
    // INSERT
    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        $_SESSION['error_message'] = "Erro ao preparar a declaração para inserção: " . mysqli_error($conn);
        header("Location: form.html");
        exit;
    }

    mysqli_stmt_bind_param($stmt, "ss", $nome, $email);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    if ($ok) {
        $_SESSION['success_message'] = "Usuário cadastrado com sucesso!";
        header("Location: listar.php"); // após inserir, vai para a lista
        exit;
    } else {
        $_SESSION['error_message'] = "Erro ao inserir: " . mysqli_stmt_error($stmt);
        header("Location: form.html");
        exit;
    }
}
mysqli_close($conn); // Fecha a conexão no final, após todas as operações
?>