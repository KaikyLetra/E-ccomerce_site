<?php
require 'util.php';

$stmt = $conn->query("SELECT * FROM usuario");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Lista de Usuários</h2>
<a href="adicionarUsuario.php">Adicionar Usuário</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nome</th><th>Email</th><th>Admin</th><th>Ações</th>
    </tr>
    <?php foreach($usuarios as $user): ?>
    <tr>
        <td><?= $user['cod_usuario'] ?></td>
        <td><?= $user['nome'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['admin'] ?></td>
        <td>
            <a href="alterarUsuario.php?id=<?= $user['cod_usuario'] ?>">Editar</a> |
            <a href="excluirUsuario.php?id=<?= $user['cod_usuario'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
