<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css"> 
    <title>Login</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

<header>
        <div class="logo-container">
            <img src="Brace Cup new logo transparente.png" alt="Logo Brace & Cup" class="logo">
        </div>
        <div class="header-text">
            <h1>Brace & Cups</h1>
            <p>E-commerce</p>
    </div>
</header>

    <nav>
        <ul>
            <li><a href="index.php">Início</a></li>
            <li><a href="carrinho.html"><img src="carrinho.png" alt="Carrinho" height="25px" width="auto"></a></li>
        </ul>
        <ul>
            <li><a href="cadastro.php">Cadastra-se</a></li>
        </ul>
    </nav>
    <form method="POST" action="" enctype="multipart/form-data" style="margin-top: 80px;"><br>LOGIN DE CONTA<br><br>
        <label>Usuário:</label>
        <input type="text" name="usuario">
        <br> <br> <br>
        <label>Senha: </label>
        <input type="password" name="senha">
        <br> <br> <br>
        <button type ="submit" class="btn">Fazer login</button>
        <br> <br>
    </form>
    <footer>
        <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
    </footer>

    <?php
        include "util.php";
        session_start();

        if ($_POST) {
            $usuario = $_POST['usuario'];
            $senha   = $_POST['senha'];

            $conn = conecta();
            $select = $conn->prepare("select nome 
                                            from usuario 
                                            where email=:usuario and senha=:senha ");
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
</body>
</html> 