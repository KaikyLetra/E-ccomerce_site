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
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>
    <form method="POST" action="insertUsuarios.php" enctype="multipart/form-data" style="margin-top: 80px;"><br>CADASTRAR CONTA<br><br>
        <label for ="nome">Usuário:</label>
        <input type="text" name="nome" required>
        <br> <br> <br>
        <label for ="email">E-mail</label>
        <input type="text" name="email" required>
        <br> <br> <br>
        <label>Senha: </label>
        <input type="password" name="senha" id="senha" required>
        <br> <br> <br>
        <label>Confirmar Senha: </label>
        <input type="password" name="confirmar_senha" id="confirmar_senha" required>
        <br> <br> <br>
        <button type ="submit" class="btn">Cadastrar-se</button>
        <br> <br>
    </form>
    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            var senha = document.getElementById("senha").value;
            var confirmarSenha = document.getElementById("confirmar_senha").value;

            if (senha !== confirmarSenha) {
                alert("As senhas não coincidem!");
                e.preventDefault();
            }
        });
    </script>
    <footer>
        <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
