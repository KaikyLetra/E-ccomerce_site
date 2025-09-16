<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Produto</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php 
    include 'header.php'; 
    if ( $_SESSION['admin'] == false )
    {
        header("Location: naoAutorizado.php");
    }
?>
    
    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Adicionar novo produto</h1>
            <a href="produtos.php" class="back-link">Voltar para a lista</a>

            <form method="POST" action="insertProdutos.php" enctype="multipart/form-data">
                <input type="text" name="nome" placeholder="nome" required>
                <input type="text" name="descricao" placeholder="Descrição" required>
                <input type="text" name="variante" placeholder="Variante" required>
                <input type="text" name="cor" placeholder="Cor" required>
                <input type="number" step="0.01" name="valor_unitario" placeholder="Valor Unitário" required>
                <input type="file" name="imagem" accept="image/*" required>
                <button type="submit" class="btn">Adicionar produto</button>
            </form>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>

</body>
</html>