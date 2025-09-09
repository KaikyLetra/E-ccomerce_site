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

            <form method="POST" action="login.php">
                <input type="email" name="usuario" placeholder="email" required>
                <input type="password" name="senha" placeholder="senha" required>
                <button type="submit" class="btn">Fazer login</button>
                <a href="#">Esqueceu a senha?</a>
                <a href="cadastro.php">Cadastrar-se</a>
            </form>
        </section>
    </main>

    <?php 
        include "util.php";
        session_start();

        if ($_POST) {
            $usuario = $_POST['usuario'];
            $senha   = $_POST['senha'];

            $conn = conecta();
            $select = $conn->prepare("select nome from usuario where email=:usuario and senha=:senha");
            $select->bindParam(":usuario", $usuario);
            $select->bindParam(":senha", $senha);
            $select->execute();
            $linha = $select->fetch();

            if ($linha['nome'] != "") {
                echo "<br>Conectado!";
                $_SESSION['statusConectado'] = true;
                $_SESSION['login'] = $linha['nome'];
            } else {
                echo "<br>Não conectado!";
                $_SESSION['statusConectado'] = false;
                $_SESSION['login'] = "";
            }
            header("location: index.php");
        }
    ?>
    
    <?php include 'footer.php'; ?>

</body>
</html>