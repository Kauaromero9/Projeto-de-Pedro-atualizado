<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca | ODS 4 - Educação de Qualidade</title>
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
                    <a href="index.php" class="nav-login">Início</a>
                    <label for="theme-toggle" class="theme-button" title="Alternar tema">
                        <span></span>
                    </label>
                </nav>
            </div>
        </header>

        <main>
            <section class="books-section">
                <div class="content-width">
                    <h1>ODS 4 - Educação de Qualidade</h1>

                    <h2>O que é a ODS 4?</h2>
                    <p>A ODS 4 faz parte dos Objetivos de Desenvolvimento Sustentável da ONU e busca garantir uma educação inclusiva, justa e de qualidade para todos.</p>

                    <h2>Qual é o seu objetivo?</h2>
                    <p>Seu objetivo é garantir que todas as pessoas tenham acesso à educação e oportunidades de aprendizagem durante toda a vida.</p>

                    <h2>Como podemos contribuir?</h2>
                    <ul>
                        <li>Incentivar a leitura e os estudos.</li>
                        <li>Combater o abandono escolar.</li>
                        <li>Promover o respeito entre os estudantes.</li>
                        <li>Facilitar o acesso à tecnologia na educação.</li>
                    </ul>

                    <h2>Por que essa ODS é importante?</h2>
                    <p>A educação ajuda a desenvolver conhecimentos, preparar para o mercado de trabalho e construir uma sociedade com mais oportunidades.</p>

                    <h2>Saiba mais</h2>
                    <p>Acesse o site oficial da ONU para conhecer outros detalhes sobre a ODS 4.</p>
                    
                    <div style="margin-top: 20px; display: flex; gap: 12px;">
                        <a href="https://brasil.un.org/pt-br/sdgs/4" target="_blank" rel="noopener noreferrer" class="button">Conhecer a ODS 4</a>
                        <a href="index.php" class="button">Voltar para a página inicial</a>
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
                    <a href="ods.php">Sobre ODS</a>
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

