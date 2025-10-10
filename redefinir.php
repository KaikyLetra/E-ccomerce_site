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

<?php
    include 'header.php';
?>

<main class="main-content">
    <section class="login-section">
        <h1 class="login-title">Esqueci a senha</h1>
     <form action='' method='post' id='login-form'>  
          <input type="password" name="senha1" placeholder="Nova senha" required><br>
          <input type="password" name="senha2" placeholder="Redigite a senha" required><br>               
          <button type="submit" class="btn" value='Alterar'>Fazer login</button>
     </form>

     <?php

          include "util.php";
          

          if ( $_POST ) {  

               $conn = conecta();
     
               // recebe senhas do form 
               $senha1 = $_POST['senha1'];
               $senha2 = $_POST['senha2'];
               
               // recupera o email salvo como var sessao em esqueci.php
               $token = $_GET['token'];
               $email = $_SESSION["email"];

               // obtem a senha do banco
               $sql = "select senha from usuario where email='$email'";              
               $senha = ValorSQL1($conn, $sql);     
               
               // confere se o token eh VERDADEIRO
               if ( $senha == $token )  {
                    if ( $senha1 == $senha2 ) {
                         $senha1 = password_hash($senha1,PASSWORD_DEFAULT);
                         ExecutaSQL($conn, "update usuario set senha='$senha1' where email='$email'");
                         echo "<br>Senha alterada com sucesso !!";
                    } else {
                         echo "<br>Senhas estão diferentes";
                    }
               } else {
                    echo "<br>Token invalido !!<br>";
               }
          
               // se o preenchimento da nova senha esta correto
               // atualiza a senha do usuario !!!

               echo "<br><br><a href='login.php'>Login</a>";
          }
     ?> 
     <br><br>
<?php include 'footer.php'; ?>
</body>
</html>