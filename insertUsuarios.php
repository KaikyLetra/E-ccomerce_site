<?php

    include "util.php";
    $conn = conecta();
    $senha = $_POST['senha'];
    $senhaCripto = password_hash($senha,PASSWORD_DEFAULT);
    $varSQL =

    "INSERT INTO usuario (nome,email,telefone,senha)

    VALUES (:nome,:email,:telefone,:senha)";

    $select = $conn->prepare($varSQL);
    $select->bindParam(':nome', $_POST['nome']);
    $select->bindParam(':email', $_POST['email']);
    $select->bindParam(':telefone', $_POST['telefone']);
    $select->bindParam(':senha', $senhaCripto);

    $select->execute();

    header("Location: login.php");
?>