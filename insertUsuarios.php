<?php

    include "util.php";
    $conn = conecta();
    $varSQL =

    "INSERT INTO usuario (nome,email,senha,admin)

    VALUES (:nome,:email,:senha,:admin)";

    $select = $conn->prepare($varSQL);
    $select->bindParam(':nome', $_POST['nome']);
    $select->bindParam(':email', $_POST['email']);
    $select->bindParam(':senha', $_POST['senha']);
    
     if (isset($_POST['admin']) && $_POST['admin'] !== "") {
        $select->bindParam(':admin', $_POST['admin']);
    } else {
        $_POST['admin'] = 0; // força um valor falso dentro do próprio POST
        $select->bindParam(':admin', $_POST['admin']);
    }

    $select->execute();

    header("Location: login.php");
?>