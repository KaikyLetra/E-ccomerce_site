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

<?php
    include 'header.php';
    if (isset($_SESSION['erro'])) {
        echo "<script>document.addEventListener('DOMContentLoaded', ()=>{ showPopup(" . json_encode($_SESSION['erro']) . "); });</script>";
        unset($_SESSION['erro']);
    }
?>

<main class="main-content">
    <section class="cadastro-section">
        <h1 class="cadastro-title">Cadastro de usuário</h1>

        <form method="POST" action="logar.php" id="cadastro-form">
            <input type="text" name="nome" placeholder="nome" required>
            <input type="email" name="email" placeholder="email" required>
            <input type="tel" name="telefone" placeholder="Telefone" required>
            <input type="password" name="senha" id="senha" placeholder="senha" required>
            <input type="password" name="confirmar_senha" id="confirmar_senha" placeholder="confirmar a senha" required>
            <button type="submit" class="btn">Confirmar Cadastro</button>
        </form>
    </section>
</main>

<!-- POPUP DE ERRO -->
<div id="error-popup" class="popup-overlay" style="display:none;">
    <div class="popup-box">
        <span class="popup-close" onclick="closePopup()">&times;</span>
        <h2>⚠ Atenção</h2>
        <p id="popup-message">Ocorreu um erro inesperado.</p>
    </div>
</div>

<script>
    // Validação de senha
    document.getElementById("cadastro-form").addEventListener("submit", function(e) {
        var senha = document.getElementById("senha").value;
        var confirmarSenha = document.getElementById("confirmar_senha").value;

        if (senha !== confirmarSenha) {
            e.preventDefault();
            showPopup("As senhas não coincidem!");
        }
    });

    // FUNÇÕES DO POPUP
    function showPopup(message) {
        const popupOverlay = document.getElementById("error-popup");
        const popupMessage = document.getElementById("popup-message");
        popupMessage.textContent = message;
        popupOverlay.style.display = "flex";
    }

    function closePopup() {
        document.getElementById("error-popup").style.display = "none";
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>
