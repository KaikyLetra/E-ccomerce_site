<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="Brace Cup new logo transparente.png" alt="Logo Brace & Cup" class="logo">
        </div>
        <div class="header-text">
            <h1>Brace & Cups</h1>
            <p>E-commerce</p>
    </div>
</header>

    <nav>
        <ul>
            <li><a href="index.html">Início</a></li>
            <li><a href="carrinho.html"><img src="carrinho.png" alt="Carrinho" height="25px" width="auto"></a></li>
        </ul>
        <ul>
            <li><a href="cadastro.php">Cadastra-se</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <aside class="left-aside">
            <h2>Mais informações</h2>
            <ul>
                <li><a href="sobreNos.html">Sobre nós</a></li>
                <li><a href="english.html">Ajuda</a></li>
                <li><a href="japanese.html">Redes sociais</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <section class="intro-section">
                <h2>Bem-vindo(a) ao nosso catálogo!</h2>
                <p>Compre produtos personalizados do nosso Colégio.</p>
                <p></p>
            </section>

            <section class="carousel-section">
                <h3>Produtos</h3>
                <div class="carousel-container">
                    <div class="carousel-slide active">
                        <img src="pulseiras.jpg" alt="Feijoada">
                        <h4>Pulseira</h4>
                        <p>Pulseiras personalizadas de cada curso.</p>
                        <a href="pulseiras.html" class="btn">Ver Pulseiras</a>
                    </div>

                    <div class="carousel-slide">
                        <img src="canecas.jpeg" alt="Canecas">
                        <h4>Canecas de curso</h4>
                        <p>Canecas personalizadas de cada curso.</p>
                        <a href="canecas.html" class="btn">Ver canecas</a>
                    </div>


                    <button class="carousel-btn prev" aria-label="Anterior">&#10094;</button>
                    <button class="carousel-btn next" aria-label="Próximo">&#10095;</button>
                </div>
            </section>
        </main>

        <aside class="right-aside">
            <h2>Sobre os produtos</h2>
            <p>Você pode comprar canecas e pulseiras personalizadas dos cursos do nosso colégio!</p>
            <p>Existem modelos como a logo do colégio e dos cursos de informática, mecânica e eletrônica</p>
            <p>Confira nossos produtos e tenha ouma ótima semana!</p>
        </aside>
    </div>

    <footer>
        <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
    </footer>

    <script src="scripts.js"></script>
</body>
</html>