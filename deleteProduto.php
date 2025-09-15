<?php
    include ("util.php");
    $conn = conecta();
    $id = $_GET['id'];
    $varSQL =
    
    "DELETE FROM produto WHERE id_produto = :id_produto";
    
    $delete = $conn->prepare($varSQL);
    $delete->bindParam(':id_produto', $id);
    
    $delete->execute();

    header("Location: produtos.php");
?>