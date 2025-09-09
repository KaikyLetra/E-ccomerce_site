<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Usuário</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>
    
    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Adicionar novo usuário</h1>
            <a href="usuario.php" class="back-link">Voltar para a lista</a>

            <form method="POST" action="insertUsuarios.php" enctype="multipart/form-data">
                <input type="text" name="nome" placeholder="nome" required>
                <input type="email" name="email" placeholder="email" required>
                <input type="password" name="senha" placeholder="senha" required>
                <input type="number" name="admin" min="0" max="1" placeholder="admin" required>
                <button type="submit" class="btn">Adicionar usuário</button>
            </form>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>

</body>
</html>