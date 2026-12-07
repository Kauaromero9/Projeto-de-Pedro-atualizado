<?php
require '../conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';

    if (!$email || empty($senha) || $senha !== $confirmar) {
        header("Location: ../cadastro.php?erro=dados_invalidos");
        exit;
    }

    $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        header("Location: ../cadastro.php?erro=email_existente");
        exit;
    }

    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");
    $stmt->execute([$email, $hash]);
 
    $_SESSION['usuario_id'] = $pdo->lastInsertId();
    $_SESSION['usuario_email'] = $email;

    header("Location: ../index.php");
    exit;
}
