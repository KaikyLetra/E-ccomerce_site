<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canecas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="imagens/icones/Caneca icone.png" type="image/png">
</head>
<body>
    <?php 
        include 'util.php';
        include 'header.php'; 
        $conn = conecta();
        $stmt = $conn->query("SELECT * FROM produto WHERE nome LIKE 'Caneca%'");
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <main class="main-content">
        <div class="main-header">
            <h1>Escolha o tipo de caneca personalizada</h1>
            <div class="main-title-box">
                <span>Canecas</span>
            </div>
        </div>

        <section class="products-grid">
            <?php foreach($produtos as $produto): 
                $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $produto['nome']); // remove espaços/acentos
                $varExtensaoPadrao = '.jpg';
                $id = $produto['id_produto'];
                $imagem = "imagens/produtos/" . $nomeSanitizado . $id . $varExtensaoPadrao;
            ?>
            <div class="product-card">
                <a href="carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>">
                    <img src="<?= $imagem ?>" alt="<?= $produto['nome'] ?>" class="product-img">
                </a>
                <h3><?= $produto['nome'] ?></h3>
                <p>R$ <?= number_format($produto['valor_unitario'], 2, ',', '.') ?></p>
                
            </div>
            <?php endforeach; ?>
        </section>  
    </main>

    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>
