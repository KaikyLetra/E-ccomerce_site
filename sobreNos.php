<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre nós</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Instagram Logo.png" type="image/png">
</head>
<body class="sobre-nos-body"> <?php include 'header.php'; ?>
    
    <div class="container sobre-nos-container"> <aside class="left-aside sobre-nos-aside"> <h2>Redes Sociais</h2>
            <div class="social-box">
                <img src="imagens/icones/Instagram logo.png" alt="Instagram Logo" class="instagram-logo"> <p>@brace_cup</p>
            </div>
        </aside>

        <main class="main-content sobre-nos-main"> <section class="intro-section">
                <h2>Quem somos?</h2>
                <p>Aqui está um pouco sobre os desenvolvedores do nosso site.</p>
            </section>

            <section class="carousel-section">
                <div class="carousel-container">
                    <div class="carousel-slide active">
                        <img src="imagens/integrantes/Arthur.jpg" alt="Arthur"> <h4>Arthur Augusto</h4>
                        <p>O Arthur é responsável pelo gerenciamento de banco de dados e pela criação do carrinho.</p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Kaiky.jpg" alt="Kaiky Letra">
                        <h4>Kaiky Letra</h4>
                        <p>Líder do grupo e desenvolvedor da estrutura e lógica e conteúdo do site. Administrador do Banco de Dados.</p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Jose.jpg" alt="José Ricardo">
                        <h4>José Ricardo</h4>
                        <p>O José é um dos responsáveis pela criação das páginas de usuário e pela estilização do site.</p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Joao.png" alt="João Guilherme">
                        <h4>João Guilherme</h4>
                        <p>O João foi responsável pela estilização dos botões do site e pela criação da tela de Login.</p>
                    </div>

                    <button class="carousel-btn prev" aria-label="Anterior">&#10094;</button>
                    <button class="carousel-btn next" aria-label="Próximo">&#10095;</button>
                </div>
            </section>
        </main>
    </div>

    <?php include 'footer.php'; ?>
    <script src="scripts.js"></script>
</body>
</html>