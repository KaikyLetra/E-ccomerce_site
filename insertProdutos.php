<?php

    include "util.php";
    $conn = conecta();
    $varSQL =

    "INSERT INTO produto (nome,descricao,variante,cor,valor_unitario,excluido,data_exclusao)

    VALUES (:nome,:descricao,:variante,:cor,:valor_unitario,:excluido,:data_exclusao)";

    $select = $conn->prepare($varSQL);
    $select->bindParam(':nome', $_POST['nome']);
    $select->bindParam(':descricao', $_POST['descricao']);
    $select->bindParam(':variante', $_POST['variante']);
    $select->bindParam(':cor', $_POST['cor']);
    $select->bindParam(':valor_unitario', $_POST['valor_unitario']);
    $select->bindParam(':excluido', $_POST['excluido']);
    $select->bindParam(':data_exclusao', $_POST['data_exclusao']);

    if ( $select->execute() > 0 ) {
    echo "<br><br>Incluido com sucesso.";

    if ( $_FILES ) {
        $id = $conn->lastInsertId();
        $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $_POST['nome']); // remove espaços/acentos
        $varExtensaoPadrao = 'jpg';
        $imagem = "imagens/" . $nomeSanitizado . $id . "." . $varExtensaoPadrao;
        $varArquivoRecebido = $_FILES['imagem']['tmp_name'];
        
        if (move_uploaded_file($varArquivoRecebido, $imagem))
            echo "<br><br>Arquivo de foto foi recebido com sucesso!";
    }
    }

    // atualiza o caminho da imagem no banco
    $update = $conn->prepare("UPDATE produto SET imagem = :imagem WHERE id_produto = :id");
    $update->bindParam(':imagem', $imagem);
    $update->bindParam(':id', $id);
    $update->execute();
        
    header("Location: produtos.php");
?>