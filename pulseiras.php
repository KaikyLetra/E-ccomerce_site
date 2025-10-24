<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulseiras</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="imagens/icones/Pulseiras icone.png" type="image/png">
</head>
<body>
        <?php 
        include 'util.php';
        include 'header.php'; 
        $conn = conecta();

        /**
         * Retorna o estoque atual (somatório de entrada.quantidade)
         */
        function obterEstoque(PDO $conn, int $idProduto): int {
            $sql = "
                SELECT 
                    COALESCE(e.estoque_inicial, 0) - COALESCE(c.total_comprado, 0) AS estoque_atual
                FROM produto p
                LEFT JOIN (
                    SELECT fk_produto, SUM(quantidade) AS estoque_inicial
                    FROM entrada
                    GROUP BY fk_produto
                ) e ON e.fk_produto = p.id_produto
                LEFT JOIN (
                    SELECT cp.fk_produto, SUM(cp.quantidade) AS total_comprado
                    FROM compra_produto cp
                    JOIN compra co ON co.id_compra = cp.fk_compra
                    WHERE co.status = 'entregue'
                    GROUP BY cp.fk_produto
                ) c ON c.fk_produto = p.id_produto
                WHERE p.id_produto = :idProduto
                LIMIT 1
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idProduto', $idProduto, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetchColumn(); // pega só o valor do estoque_atual
            return $resultado !== false ? (int)$resultado : 0;
        }

        $stmt = $conn->query("SELECT * FROM produto WHERE nome LIKE 'Pulseira%'");
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <main class="main-content">
        <div class="main-header">
            <h1>Escolha o tipo de pulseira personalizada</h1>
            <div class="main-title-box">
                <span>Pulseiras</span>
            </div>
        </div>

        <section class="products-grid">
            <?php 
            $fotoPadrao = "imagens/styles/imgDefault.jpg";
            foreach($produtos as $produto): 
                $id = $produto['id_produto'];
                $imagem = $produto['imagem'];
                $nome = $produto['nome'];
            ?>
            <div class="product-card">
                <a href="carrinho.php?operacao=INCLUIR&id_produto=<?= $id ?>">
                    <?php if ($imagem != null || $imagem != ""){
                        echo "<img src='$imagem' alt= '$nome' class='product-img'>";
                    } else {
                        echo "<img src='$fotoPadrao'";
                    }
                    ?>
                </a>
                <h3 style="font-weight: bold;"><?= $produto['nome'] ?></h3>
                <p style="font-weight: bold;">R$ <?= number_format($produto['valor_unitario'], 2, ',', '.') ?></p>
                <p style="font-weight: bold;"><?= $produto['descricao'] ?></p>
                <p style="font-weight: bold;">Quantidade no estoque: 
                    <?php 
                        $estoque = obterEstoque($conn, $produto['id_produto']);
                        echo $estoque == 0 ? "Esgotado" : $estoque;
                    ?>
                </p>

                
            </div>
            <?php endforeach; ?>
        </section>  
    </main>

    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
</body>
</html>