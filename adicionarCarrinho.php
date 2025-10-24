<?php

    include "util.php";
    $conn = conecta();
    $id = $_GET['id'];

    $varSQL1 = "SELECT * FROM compra_produto WHERE fk_produto = fk_produto";

    $select = $conn->prepare($varSQL1);
    $select->bindParam(':fk_usuario', $id);
    $select->execute();
    $linha = $select->fetch();

    $quantidade = $linha['quantidade'];
    
    if ($linha < 0)
    {
        //Não terminei
        $varSQL2 = "INSERT INTO compra_produto
        (fk_produto, fk_compra, quantidade, valor_unitario)
        VALUES
        (:fk_produto, :fk_compra :quantidade, :valor_unitario";
        
        $insert = $conn->prepare($varSQL2);
        $insert->bindParam(':fk_produto', $id);
        $insert->bindParam(':fk_compra', $id);
        $insert->bindParam(':quantidade', 1);
        $insert->bindParam(':valor_unitario', $id);
        $update->execute();
    } else {
        $varSQL2 = "UPDATE compra_produto 
        SET
        quantidade = :quantidade
        WHERE fk_produto = :fk_produto";
        
        $quantidade = $quantidade + 1;
        $update = $conn->prepare($varSQL2);
        $update->bindParam(':quantidade', $quantidade);
        $update->bindParam(':fk_usuario', $id);
        $update->execute();
    }

    header("Location: carrinho.php");
?>