<?php

    include "util.php";
    $conn = conecta();
    $varSQL = "UPDATE usuario 
        SET
        nome = :nome, email = :email, telefone = :telefone, senha = :senha, admin = :admin
        WHERE id_usuario = :id_usuario";

    $update = $conn->prepare($varSQL);
    $senha = $_POST['senha'];
    $senhaCripto = password_hash($senha,PASSWORD_DEFAULT);
    $update->bindParam(':id_usuario',$_POST['id_usuario']);
    $update->bindParam(':nome',$_POST['nome']);
    $update->bindParam(':email',$_POST['email']);
    $update->bindParam(':telefone',$_POST['telefone']);
    $update->bindParam(':senha',$senhaCripto);
    $update->bindParam(':admin',$_POST['admin']);

    $update->execute();

    header("Location: usuarios.php");
?>