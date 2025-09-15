<?php
    include "util.php";
    $conn = conecta();

    $varSQL = "UPDATE produto
                SET nome = :nome, descricao = :descricao, variante = :variante, 
                cor = :cor, valor_unitario = :valor_unitario,
                excluido = :excluido,
                data_exclusao = :data_exclusao, imagem = :imagem
                WHERE id_produto = :id";
    
    $update = $conn->prepare($varSQL);
    $update->bindParam(':id', $_POST['id_produto']);
    $update->bindParam(':nome', $_POST['nome']);
    $update->bindParam(':descricao', $_POST['descricao']);
    $update->bindParam(':variante', $_POST['variante']);
    $update->bindParam(':cor', $_POST['cor']);
    $update->bindParam(':valor_unitario', $_POST['valor_unitario']);
    $update->bindParam(':excluido', $_POST['excluido']);
    $update->bindParam(':data_exclusao', $_POST['data_exclusao']);

    $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $_POST['nome']); // remove espaços/acentos
    $varExtensaoPadrao = 'jpg';
    $id = $_POST['id_produto'];
    $imagem = "imagens/produtos/".$nomeSanitizado.$id.".".$varExtensaoPadrao;
    $update->bindParam(':imagem', $imagem);

    if ( $update->execute() > 0 ) {
        echo "<br><br>Alterado com sucesso.";

        if ( $_FILES ) {
        $varArquivoRecebido = $_FILES['imagem']['tmp_name'];
        
        if (move_uploaded_file($varArquivoRecebido, $imagem))
            echo "<br><br>Arquivo de foto foi recebido com sucesso!";
        }
    }
    
    header("Location: produtos.php");
?>