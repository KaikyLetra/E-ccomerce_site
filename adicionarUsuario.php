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
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
    <form method="POST" action="insertUsuarios.php" enctype="multipart/form-data" style="margin-top: 80px;"><br>Adicionar novo Usuário<br><br>
        <label for ="nome">Usuário:</label>
        <input type="text" name="nome">
        <br> <br> <br>
        <label for ="email">E-mail</label>
        <input type="text" name="email">
        <br> <br> <br>
        <label>Senha: </label>
        <input type="password" name="senha">
        <br> <br> <br>
        <label>Administrador: </label>
        <input input type="number" name="admin" min="0" max="1" required>
        <button type ="submit" class="btn">Adicionar usuario</button>
        <br> <br>
    </form>
    <footer>
        <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
