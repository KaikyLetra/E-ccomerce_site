<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

    <?php include 'header.php'; ?>
    
    <main class="main-content">
        <section class="cadastro-section">
            <h1 class="cadastro-title">Cadastro de usuário</h1>

            <form method="POST" action="insertUsuarios.php">
                <input type="text" name="nome" placeholder="nome" required>
                <input type="email" name="email" placeholder="email" required>
                <input type="tel" name="telefone" placeholder="Telefone" required>
                <input type="password" name="senha" id="senha" placeholder="senha" required>
                <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="confirmar a senha" required>
                <button type="submit" class="btn">Confirmar Cadastro</button>
            </form>
        </section>
    </main>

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

    <?php include 'footer.php'; ?>
</body>
</html>