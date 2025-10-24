<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Usuário</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>
    <?php
        include "util.php";
        $conn = conecta();
        $id = $_GET['id'];
        $varSQL = "SELECT * FROM usuario WHERE id_usuario = :id";

        $select = $conn->prepare($varSQL);
        $select->bindParam(':id', $id);
        $select->execute();
        $linha = $select->fetch();

        $id = $linha['id_usuario'];
        $nome = $linha['nome'];
        $email = $linha['email'];
        $telefone = $linha['telefone'];
        $senha = $linha['senha'];
        $adm =  $linha['admin'];
    ?>
    <?php 
        include 'header.php'; 
        if ( $_SESSION['admin'] == false )
        {
            header("Location: naoAutorizado.php");
        }
    ?>

    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Alterar usuário</h1>

            <form method='post' action='updateUsuarios.php'>
                <input type='hidden' name='id_usuario' value='<?php echo $id; ?>'>
                <input type="text" name="nome" value='<?php echo $nome; ?>' placeholder="nome" required>
                <input type="email" name="email" value='<?php echo $email; ?>' placeholder="email" required>
                <input type="tel" name="telefone" value='<?php echo $telefone; ?>' placeholder="Telefone" required>
                <input type="numeric" name="senha" value="<?php echo $senha; ?>" placeholder="senha" required>
                <input type="number" name="admin" min="0" max="1" value="<?php echo $adm ?>" placeholder="admin (0 ou 1)" required>
                <button type="submit" class="btn">Salvar Alterações</button>
            </form>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>