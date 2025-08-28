<?php

    include "util.php";
    $conn = conecta();
    $varSQL =

    "insert into usuario (nome,email,senha,adm)

    values (:nome,:email,:senha,:adm)";

    $select = $conn->prepare($varSQL);
    $select->bindParam(':nome', $_POST['nome']);
    $select->bindParam(':email', $_POST['email']);
    $select->bindParam(':senha', $_POST['senha']);
    
     if (isset($_POST['adm']) && $_POST['adm'] !== "") {
        $select->bindParam(':adm', $_POST['adm']);
    } else {
        $_POST['adm'] = 0; // força um valor falso dentro do próprio POST
        $select->bindParam(':adm', $_POST['adm']);
    }

    $select->execute();

    header("Location: login.php");
?>