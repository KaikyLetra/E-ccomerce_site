<?php

    include "util.php";
    $conn = conecta();
    $senha = $_POST['senha'];
    $senhaCripto = password_hash($senha,PASSWORD_DEFAULT);
    try{
        $varSQL =

        "INSERT INTO usuario (nome,email,telefone,senha)

        VALUES (:nome,:email,:telefone,:senha)";

        $select = $conn->prepare($varSQL);
        $select->bindParam(':nome', $_POST['nome']);
        $select->bindParam(':email', $_POST['email']);
        $select->bindParam(':telefone', $_POST['telefone']);
        $select->bindParam(':senha', $senhaCripto);

        $select->execute();

        $idUsuario = $conn->lastInsertId();
        
        if ( $_POST ) {
            session_start();

            $email = $_POST['email'];
            $conn = conecta();

            $select = $conn->prepare("select nome,senha,admin 
                                    from usuario 
                                    where email=:email");

            $select->bindParam(":email",$email);

            $senha   = $_POST['senha'];

            $select->execute();

            
            $linha = $select->fetch();
            
            if ( password_verify($senha,$linha['senha']) ) {
                $_SESSION['statusConectado'] = true;
                $_SESSION['admin'] = $linha['admin'];
                $_SESSION['login'] = $linha['nome'];
                $_SESSION['id_usuario'] = $idUsuario;
            } else {
                $_SESSION['statusConectado'] = false;
                $_SESSION['admin'] = false;
                $_SESSION['login'] = "";
            }
            
            header("location: index.php");                     
        }
    }
    catch (PDOException $e) {
        session_start();
        if ($e->getCode() == "23505") { // Postgres unique_violation
            $_SESSION['erro'] = "Este e-mail já está cadastrado!";
        } else {
            $_SESSION['erro'] = "Erro inesperado. Tente novamente.";
        }
        header("Location: cadastro.php"); // volta pro formulário
        exit;
    }
?>