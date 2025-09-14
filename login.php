<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>
    
    <main class="main-content">
        <section class="login-section">
            <h1 class="login-title">Login de usuario</h1>

            <form method="POST">
                <input type="email" name="email" placeholder="email" required>
                <input type="password" name="senha" placeholder="senha" required>
                <button type="submit" class="btn">Fazer login</button>
                <a href="#">Esqueceu a senha?</a>
                <a href="cadastro.php">Cadastrar-se</a>
            </form>
        </section>
    </main>

    <?php
         
         if ( $_POST ) {
            include "util.php";
            session_start();

            $email = $_POST['email'];
            $conn = conecta();

			$select = $conn->prepare("select nome,senha,admin 
                                      from usuario 
                                      where email=:email");

            $select->bindParam(":email",$email);


            /*
             OBSERVACAO, ao adotarmos criptografia na senha, 
             lembre que insertUsuario.php precisara passar por uma melhoria:
             (...)
              $senhaCripto = password_hash($senha,PASSWORD_DEFAULT);
              $insert->bindParams(":senha",$senhaCripto);
             (...)
            */

            $senha   = $_POST['senha'];

            $select->execute();
            $linha = $select->fetch();
            
            if ( password_verify($senha,$linha['senha']) ) {
                $_SESSION['statusConectado'] = true;
                $_SESSION['admin'] = $linha['admin'];
                $_SESSION['login'] = $linha['nome'];
            } else {
                $_SESSION['statusConectado'] = false;
                $_SESSION['admin'] = false;
                $_SESSION['login'] = "";
            }
            
            header("location: index.php");            
                        
         }       
    ?>
    
    <?php include 'footer.php'; ?>

</body>
</html>