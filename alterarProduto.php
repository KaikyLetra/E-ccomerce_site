<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Produto</title>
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

    <?php
        include "util.php";
        $conn = conecta();
        $id = $_GET['id'];
         $varSQL = "SELECT * FROM produto WHERE id_produto = :id";

        $select = $conn->prepare($varSQL);
        $select->bindParam(':id', $id);
        $select->execute();
        $linha = $select->fetch();

        $id = $linha['id_produto'];
        $nome = $linha['nome'];
        $descricao = $linha['descricao'];
        $variante = $linha['variante'];
        $cor =  $linha['cor'];
        $valor_unitario = $linha['valor_unitario'];
        $excluido = $linha['excluido'];
        $data_exclusao = $linha['data_exclusao'];
        $imagem = $linha['imagem'];
    ?>

    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Alterar produto</h1>

            <form method='post' action='updateProduto.php' enctype="multipart/form-data">
                <input type='hidden' name='id_produto' value='<?php echo $id; ?>'>
                <input type="text" name="nome" value='<?php echo $nome; ?>' placeholder="nome" required>
                <input type='text' name='descricao' value='<?php echo $descricao; ?>' placeholder="descrição">
                <input type='text' name='variante' value='<?php echo $variante; ?>' placeholder="variante">
                <input type='text' name='cor' value='<?php echo $cor; ?>' placeholder="cor">
                <input type='numeric' setp="0.01" name='valor_unitario' value='<?php echo $valor_unitario; ?>' placeholder="valor unitário">
                <input type="number" name="excluido" min="0" max="1" value='<?php echo $excluido; ?>' placeholder="excluido (0 ou 1)" required>
                <input type="date" name="data_exclusao" value="<?php echo $data_exclusao; ?>" placeholder="data de exclusão" required>
                <input type="file" name="imagem" accept="image/*" value="<?php echo $imagem ?>" placeholder="Imagem" required>
                <button type="submit" class="btn">Salvar Alterações</button>
            </form>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>