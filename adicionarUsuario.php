<?php
require 'util.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $admin = $_POST['admin'];

    $stmt = $conn->prepare("INSERT INTO usuario (nome, email, senha, admin) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha, $admin]);

    header("Location: usuarios.php");
}
?>

<h2>Adicionar Usuário</h2>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    Senha: <input type="text" name="senha" maxlength="10" required><br>
    Admin (0 ou 1): <input type="number" name="admin" min="0" max="1" required><br>
    <button type="submit">Salvar</button>
</form>
