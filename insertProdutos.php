<?php

error_reporting(E_ALL);
ini_set('display_errors',1);
    include "util.php";
    $conn = conecta();
    $varSQL = "INSERT INTO produto (nome,descricao,variante,cor,valor_unitario)
               VALUES (:nome,:descricao,:variante,:cor,:valor_unitario)";

    $select = $conn->prepare($varSQL);
    $select->bindParam(':nome', $_POST['nome']);
    $select->bindParam(':descricao', $_POST['descricao']);
    $select->bindParam(':variante', $_POST['variante']);
    $select->bindParam(':cor', $_POST['cor']);
    $select->bindParam(':valor_unitario', $_POST['valor_unitario']);

    if ($select->execute() > 0 ) {
        echo "<br><br>Incluido com sucesso.";

        if ( $_FILES ) {
              $id = $conn->lastInsertId();
              $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $_POST['nome']); // remove espaços/acentos
              $varExtensaoPadrao = 'jpg';
              $imagem = $nomeSanitizado . $id . "." . $varExtensaoPadrao;
              $varArquivoRecebido = $_FILES['imagem']['tmp_name'];
              if (  move_uploaded_file($varArquivoRecebido, "imagens/produtos/$imagem") ) 
              {
                echo "<br><br>Arquivo de foto foi recebido com sucesso!";
                // atualiza o caminho da imagem no banco
                echo $imagem;
      
                $update = $conn->prepare("UPDATE produto SET imagem = :imagem WHERE id_produto = :id");
                $update->bindParam(':imagem', $imagem);
                $update->bindParam(':id', $id);
                $update->execute();
      
              } else { 
                echo "nao deu certo";
                exit;
              }

              //exit;                    
        }
    }
    
    header("Location: produtos.php");
?>