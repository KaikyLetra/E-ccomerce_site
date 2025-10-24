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
                <a href="https://www.instagram.com/brace_cupltda/"><img src="imagens/icones/instagram.png" alt="Instagram" class="instagram-logo"></a> <p>@brace_cupltda  </p>
            </div>
        </aside>

        <main class="main-content sobre-nos-main"> <section class="intro-section">
                <h2>Quem somos?</h2>
                <p>Aqui está um pouco sobre os desenvolvedores do nosso site.</p>
            </section>

            <section class="carousel-section">
                <div class="carousel-container">
                    <div class="carousel-slide active">
                        <img src="imagens/integrantes/Kaiky.jpg" alt="Kaiky Letra">
                        <h4>Kaiky Letra</h4>
                        <p style="font-weight: bold;">Líder do grupo e desenvolvedor da estrutura e lógica e conteúdo do site.
                            Criou o HTML, CSS e Javascript do site. 
                            Administrador do Banco de Dados.</p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Arthur.jpg" alt="Arthur"> <h4>Arthur Augusto</h4>
                        <p style="font-weight: bold;">Responsável pelo gerenciamento de banco de dados e pelo visual artístico do site.
                            Responsável pelo gerenciamento local de dados do site.
                        </p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Jose.jpg" alt="José Ricardo">
                        <h4>José Ricardo</h4>
                        <p style="font-weight: bold;">Responsável pela criação da rede social do site. Criou as estampas e personagens
                            das canecas e design das pulseiras. Responsável pela busca de parcerias pra empresa.
                        </p>
                    </div>

                    <div class="carousel-slide">
                        <img src="imagens/integrantes/Joao.jpg" alt="João Guilherme">
                        <h4>João Guilherme</h4>
                        <p style="font-weight: bold;">Responsável pelos desigins de logotipo e base de materiais dos produtos. 
                            Maior pontualidade e disponibilidade do grupo. Desenvolveu a responsividade para celulares.
                        </p>
                    </div>

                    <button class="carousel-btn prev" aria-label="Anterior">&#10094;</button>
                    <button class="carousel-btn next" aria-label="Próximo">&#10095;</button>
                </div>
            </section>
        </main>

        <aside class="mvv">
                <div class="mvv-item">
                    <h3 style="text-decoration: underline;">Missão</h3>
                    <p>Nossa missão é fazer com que nossos clientes se sintam bem ao usar acessórios e tenham confiança naquilo que escolhem para usar em uma ocasião especial.</p>
                </div>

                <div class="mvv-item">
                    <h3 style="text-decoration: underline;">Visão</h3>
                    <p>Se tornar exemplo de sucesso e empreendedorismo para as futuras gerações de empreendedores.</p>
                </div>

                <div class="mvv-item">
                    <h3 style="text-decoration: underline;">Valores</h3>
                    <ul style="list-style-type: circle;">
                        <li>Honestidade</li>
                        <li>Qualidade</li>
                        <li>Criatividade</li>
                        <li>Compromisso com o Cliente</li>
                        <li>Personalização com Propósito</li>
                    </ul>
                </div>
        </aside>
    </div>

    <?php include 'footer.php'; ?>
    <script src="scripts.js"></script>
</body>
</html>