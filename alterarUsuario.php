<?php
require 'util.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $admin = $_POST['admin'];

    $stmt = $conn->prepare("UPDATE usuario SET nome=?, email=?, senha=?, admin=? WHERE cod_usuario=?");
    $stmt->execute([$nome, $email, $senha, $admin, $id]);

    header("Location: usuarios.php");
}

$stmt = $conn->prepare("SELECT * FROM usuario WHERE cod_usuario = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Alterar Usuário</h2>
<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $user['nome'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>" required><br>
    Senha: <input type="text" name="senha" maxlength="10" value="<?= $user['senha'] ?>" required><br>
    Admin (0 ou 1): <input type="number" name="admin" min="0" max="1" value="<?= $user['admin'] ?>" required><br>
    <button type="submit">Salvar Alterações</button>
</form>
