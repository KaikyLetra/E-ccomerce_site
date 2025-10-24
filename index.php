<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial - Brace&Cup</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="welcome-message">
            <h1>Bem-vindo(a) a Brace&Cup!</h1>
            <p>Selecione um tipo de produto</p>
        </div>

        <section class="product-selection">
            <div class="product-item">
                <h2>Canecas</h2>
                <a href="canecas.php" class="product-image">
                    <img src="imagens/canecas/Caneca generica.jpg" alt="Imagem de Canecas" class="imagem-index">
                </a>
            </div>

            <div class="product-item">
                <h2>Pulseiras</h2>
                <a href="pulseiras.php" class="product-image">
                    <img src="imagens/pulseiras/pulseiras.jpg" width="436" height="293" alt="Imagem de Pulseiras">
                </a>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="scripts.js"></script>
</body>
</html>