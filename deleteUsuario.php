<?php
    include ("util.php");
    $conn = conecta();
    $id = $_GET['id'];
    $varSQL =
    
    "DELETE FROM usuario WHERE cod_usuario = :id";
    
    $delete = $conn->prepare($varSQL);
    $delete->bindParam(':id', $id);
    
    $delete->execute();

    header("Location: usuarios.php");
?>