<?php

require 'conexao/conexao.php';
$stmt = $pdo->query("SELECT * FROM livros");
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca | Início</title>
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
                    <a href="ods4_educacao_de_qualidade.php" class="nav-login">Sobre ODS</a>
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <span class="nav-login">Olá, <?= htmlspecialchars($_SESSION['usuario_email']) ?></span>
                        <a href="php/logout.php" class="button button-small">Sair</a>
                    <?php else: ?>
                        <a href="login.php" class="nav-login">Login</a>
                        <a href="cadastro.php" class="button button-small">Cadastro</a>
                    <?php endif; ?>
                    <label for="theme-toggle" class="theme-button" title="Alternar tema">
                        <span></span>
                    </label>
                </nav>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="content-width hero-content">
                    <h1>Bem-vindo à Biblioteca</h1>
                    <p>Descubra milhões de livros e organize seus favoritos</p>
                    <form class="search-form" onsubmit="return false;">
                        <input type="text" id="campo-busca" placeholder="Buscar livros ou autores">
                        <button type="button" class="button search-button">Buscar</button>
                    </form>
                </div>
            </section>

            <section class="books-section">
                <div class="content-width">
                    <h2>Livros Populares</h2>
                    <div class="book-grid">
                        <?php foreach ($livros as $livro): ?>
                            <article class="book-card">
                                <a href="detalhes.php?id=<?= $livro['id'] ?>" class="book-cover-link">
                                    <img src="<?= htmlspecialchars($livro['capa']) ?>" alt="Capa de <?= htmlspecialchars($livro['titulo']) ?>" class="book-cover">
                                </a>
                                <div class="book-info">
                                    <h3><?= htmlspecialchars($livro['titulo']) ?></h3>
                                    <p><?= htmlspecialchars($livro['autor']) ?></p>
                                    <a href="detalhes.php?id=<?= $livro['id'] ?>" class="button book-button">Detalhes</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="content-width footer-inner">
                <div>
                    <strong class="footer-brand">📖 Biblioteca</strong>
                    <p>Um bom livro abre portas para novos mundos.</p>
                </div>
                <nav class="footer-links">
                    <a href="index.php">Início</a>
                    <a href="ods4_educacao_de_qualidade.php">Sobre ODS</a>
                    <a href="login.php">Entrar</a>
                    <a href="cadastro.php">Criar conta</a>
                </nav>
                <p class="footer-credit">Feito por João, Julio e Kauã.</p>
            </div>
        </footer>
    </div>

    <script src="js/app.js"></script>
</body>
</html>

