<?php
require '../conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$email || empty($senha)) {
        header("Location: ../login.php?erro=campos_vazios");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, email, senha FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && (password_verify($senha, $usuario['senha']) || $senha === $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_email'] = $usuario['email'];
        header("Location: ../index.php");
        exit;
    }

    header("Location: ../login.php?erro=credenciais_invalidas");
    exit;
}
