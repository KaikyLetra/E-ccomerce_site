<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="imagens/icones/carrinho.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="cart-container">
        <h1 class="cart-title">Carrinho</h1>
        
        <div class="cart-item">
            <div class="cart-img-box">
                <img src="imagens/canecas/Caneca informatica.jpg" alt="Produto" class="cart-img">
            </div>
            <div class="cart-info">
                <div class="cart-info-box">Informações do produto</div>
                <div class="cart-info-box">QTD</div>
            </div>
        </div>

        <button class="btn-finalizar">Finalizar Compra</button>
        <br>
        <div class="privacy">Termos de privacidade</div>
        <a href="index.html" class="cart-back">Voltar para o início</a>

    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
