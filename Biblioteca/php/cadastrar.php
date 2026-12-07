<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca | Cadastro</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <input type="checkbox" id="theme-toggle" class="theme-toggle" aria-label="Alternar tema">

    <div class="site-shell">
        <header class="site-header">
            <div class="header-inner">
                <a href="index.php" class="brand">
                    <span class="brand-icon">📖</span> Biblioteca
                </a>
                <nav class="header-nav">
                    <a href="login.php" class="nav-login">Login</a>
                    <a href="cadastro.php" class="button button-small">Cadastro</a>
                    <label for="theme-toggle" class="theme-button" title="Alternar tema">
                        <span></span>
                    </label>
                </nav>
            </div>
        </header>

        <main class="auth-main">
            <div class="auth-panel">
                <h1>Criar Conta</h1>
                <p class="auth-subtitle">Junte-se à nossa comunidade de leitores</p>

                <form action="php/cadastrar.php" method="POST" class="auth-form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>

                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>

                    <label for="confirmar_senha">Confirmar Senha</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>

                    <button type="submit" class="button auth-submit signup-submit">Criar Conta</button>
                </form>

                <div class="form-divider">Ou continue com</div>

                <button type="button" class="social-button">
                    <strong>G</strong> Google
                </button>

                <p class="auth-switch">
                    Já tem uma conta? <a href="login.php">Faça login</a>
                </p>
            </div>
        </main>

        <footer class="auth-footer">
            <a href="index.php">← Voltar para a biblioteca</a>
            <span>Feito por João, Julio e Kauã.</span>
        </footer>
    </div>

    <script src="js/app.js"></script>
</body>
</html>

