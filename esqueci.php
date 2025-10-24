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
        Enviar recuperacao da senha para<br>
        <input type="email" name="email" placeholder="email" required>
        <button type="submit" class="btn">Enviar email</button>
     </form>
    </section>
     
     <?php
        include "util.php";
        include "emails.php";

        if ( $_POST ) {   
          /*
            O usuario devera saber qual eh o seu email 
            para poder receber um link de recuperacao.
            O link de recuperacao eh uma chamada GET para um codigo php
            que vai receber um token, o token recebido na vdd eh a senha antiga 
            criptografada que foi obtida do email valido informado. 
            Essa senha sera trocada em redefinir.php.
            Ao receber o token e verificar se bate com a senha atual, 
            estamos assegurando que nao houve uma tentativa de quebra de seguranca. 
            Ai o programa pede nova senha e altera      
          */
          $conn = conecta();
          $email = $_POST['email'];
          $select = $conn->prepare("select nome,senha from usuario where email=:email ");
          $select->bindParam(':email',$email);
          $select->execute();
          $linha = $select->fetch();
          
          if ( $linha ) {
            
            $token = $linha['senha']; 
            
            $nome = $linha['nome'];
            
            $seusite = "eq4.ini2b"; // por exemplo - mude para o nome do seu site ecommerce !!
            
            $html="<h4>Redefinir sua senha</h4><br>
                  <b>Oi $nome</b>, <br>
                  Clique no link para redefinir sua senha:<br>
                  http://$seusite.projetoscti.com.br/redefinir.php?token=$token";
            
            // guarda o email pra recuperar a senha em redefinir.php
            $_SESSION["email"] = $email;

            if ( EnviaEmail ( $email, '* Recupere a sua senha !! *', $html ) ) {
                  echo "<br><b>Email enviado com sucesso</b> (verifique sua caixa de spam se nao encontrar)";
            }   

          } else {
            echo "<br>Email não cadastrado";
          }

          echo "<br><br><a href='login.php'>Voltar</a>";
        }    
     ?>
<?php include 'footer.php'; ?>
</body>
</html>