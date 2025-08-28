<?php

include "util.php";
$conn = conecta();
$varSQL = "UPDATE usuario 
    SET
    nome = :nome, email = :email, senha = :senha, adm = :adm
    WHERE cod_usuario = :cod_usuario";

$update = $conn->prepare($varSQL);
$update->bindParam(':cod_usuario',$_POST['cod_usuario']);
$update->bindParam(':nome',$_POST['nome']);
$update->bindParam(':email',$_POST['email']);
$update->bindParam(':senha',$_POST['senha']);
$update->bindParam(':adm',$_POST['adm']);

$update->execute();

header("Location: usuarios.php");
?>