<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Usuário</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>
    <?php
        include "util.php";
        $conn = conecta();
        $id = $_GET['id']; // recupera o id
        $varSQL =

            "SELECT * FROM usuario WHERE id_usuario = :id";

        $select = $conn->prepare($varSQL);
        $select->bindParam(':id', $id);
        $select->execute();
        $linha = $select->fetch(); // não tem while, é 1 linha

        $id = $linha['id_usuario'];
        $nome = $linha['nome'];
        $email = $linha['email'];
        $senha = $linha['senha'];
        $adm =  $linha['admin'];
    ?>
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
            <li><a href="index.html">Início</a></li>
            <li><a href="carrinho.html"><img src="carrinho.png" alt="Carrinho" height="25px" width="auto"></a></li>
        </ul>
        <ul>
            <li><a href="cadastro.php">Cadastra-se</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <div class="container">
        <aside class="left-aside">
            <h2>Mais informações</h2>
            <ul>
                <li><a href="sobreNos.html">Sobre nós</a></li>
                <li><a href="english.html">Ajuda</a></li>
                <li><a href="japanese.html">Redes sociais</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <section class="intro-section">
                <h2>Alterar Usuário</h2>
                <form method='post' action='updateUsuarios.php'>
                    <input type='hidden' name='id_usuario' value='<?php echo $id; ?>'>
                    Nome: <input type="text" name="nome" value='<?php echo $nome; ?>'required><br>
                    Email: <input type="email" name="email" value='<?php echo $email; ?>'required><br>
                    Senha: <input type="text" name="senha" value="<?php echo $senha; ?>"required><br>
                    Admin (0 ou 1): <input type="number" name="admin" min="0" max="1" value="<?php echo $adm ?>" required><br>
                    <button type="submit">Salvar Alterações</button>
                </form>
            </section>
        </main>

        <aside class="right-aside">
            <h2>Sobre os produtos</h2>
            <p>Você pode comprar canecas e pulseiras personalizadas dos cursos do nosso colégio!</p>
            <p>Existem modelos como a logo do colégio e dos cursos de informática, mecânica e eletrônica</p>
            <p>Confira nossos produtos e tenha ouma ótima semana!</p>
        </aside>
    </div>

    <footer>
        <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
    </footer>

    <script src="scripts.js"></script>
</body>
</html>
