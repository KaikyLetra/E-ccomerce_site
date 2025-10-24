<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Administrador</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>
    
    <?php 
        if ( $_SESSION['admin'] == false )
        {
            header("Location: naoAutorizado.php");
        }
    ?>

    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Adicionar novo Administrador</h1>
            <a href="usuarios.php" class="back-link">Voltar para a lista</a>

            <form action=""method="post">
                <input type="text" name="nome" placeholder="nome" required>
                <input type="email" name="email" placeholder="email" required>
                <input type="tel" name="telefone" placeholder="telefone" required>
                <input type="password" name="senha" placeholder="senha" required>
                <button type="submit" class="btn">Adicionar usuário</button>
            </form>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>

</body>
</html>

<?php 
    if ( $_POST ) {
        
        include "util.php";
        
        $conn = conecta();

        $nome    = $_POST['nome'];
        $usuario = $_POST['email'];
        $telefone = $_POST['telefone'];

        $senha   =  password_hash($_POST['senha'],PASSWORD_DEFAULT);

        $insert = $conn->prepare("INSERT INTO usuario (nome,email,telefone,senha,admin) VALUES
                                (:nome,:email,:telefone,:senha,true)");

        $insert->bindParam(":nome",$nome);
        $insert->bindParam(":email",$usuario);
        $insert->bindParam(":telefone",$telefone);
        $insert->bindParam(":senha",$senha);

        if ( $insert->execute() ) {
            echo "Admin $nome criado com sucesso !";
            header("Location: usuarios.php");
        }
    }


?>