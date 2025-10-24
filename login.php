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

<?php
    include 'header.php';
?>

<main class="main-content">
    <section class="login-section">
        <h1 class="login-title">Login de usuário</h1>

        <form method="POST" id="login-form">
            <input type="email" name="email" placeholder="email" required>
            <input type="password" name="senha" placeholder="senha" required>
            <button type="submit" class="btn">Fazer login</button>
            <a href="esqueci.php">Esqueceu a senha?</a>
            <a href="cadastro.php">Cadastrar-se</a>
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

<?php
if ($_POST) {
    include "util.php";
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conn = conecta();

    try {
        $select = $conn->prepare("SELECT id_usuario, nome, senha, admin FROM usuario WHERE email=:email");
        $select->bindParam(":email", $email);
        $select->execute();
        $linha = $select->fetch();

        if ($linha && password_verify($senha, $linha['senha'])) {
            $_SESSION['statusConectado'] = true;
            $_SESSION['admin'] = $linha['admin'];
            $_SESSION['login'] = $linha['nome'];
            $_SESSION['id_usuario'] = $linha['id_usuario'];
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['statusConectado'] = false;
            $_SESSION['admin'] = false;
            $_SESSION['login'] = "";
            $_SESSION['erro'] = "Email ou senha incorreta!";
            header("Location: login.php");
            exit;
        }

    } catch (Exception $e) {
        $_SESSION['erro'] = "Ocorreu um erro no login: " . $e->getMessage();
        header("Location: login.php");
        exit;
    }
}
?>

<script>
    // Mostra o popup se houver erro no PHP
    <?php
    if (isset($_SESSION['erro'])) {
        echo "document.addEventListener('DOMContentLoaded', ()=>{ showPopup(" . json_encode($_SESSION['erro']) . "); });";
        unset($_SESSION['erro']);
    }
    ?>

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
