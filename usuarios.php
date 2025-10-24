<?php
include "util.php";
$conn = conecta();

// Busca usuários
$stmt = $conn->query("SELECT * FROM usuario");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>
    
<?php 
    include 'header.php'; 
    if ( $_SESSION['admin'] == false )
    {
        header("Location: naoAutorizado.php");
    }
?>


<div class="container">
    
    <main class="main-content">
        <section class="intro-section">
            <h2>Usuários cadastrados</h2>
        </section>

        <h2>Lista de Usuários</h2>
        <a href="adicionarUsuario.php" class="btn-add">Adicionar Usuário</a>
        <br>
        <a href="insertAdmin.php" class="btn-add">Adicionar Adiministrador</a>

        <table class="tabela-usuarios tabela-responsiva">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Admin</th>
                    <th>Excluído</th>
                    <th>Data Exclusão</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $user): ?>
                    <tr>
                        <td data-label="ID" style="font-weight: bold;"><?= $user['id_usuario'] ?></td>
                        <td data-label="Nome" style="font-weight: bold;"><?= htmlspecialchars($user['nome']) ?></td>
                        <td data-label="Email" style="font-weight: bold;"><?= htmlspecialchars($user['email']) ?></td>
                        <td data-label="Telefone" style="font-weight: bold;"><?= htmlspecialchars($user['telefone']) ?></td>
                        <td data-label="Admin" style="font-weight: bold;"><?= htmlspecialchars($user['admin']) ?></td>
                        <td data-label="Excluído" style="font-weight: bold;"><?= htmlspecialchars($user['excluido']) ?></td>
                        <td data-label="Data Exclusão" style="font-weight: bold;"><?= htmlspecialchars($user['data_exclusao']) ?></td>
                        <td class="acoes" data-label="Ações">
                            <a href="alterarUsuario.php?id=<?= $user['id_usuario'] ?>" class="btn-edit">Editar</a>
                            <a href="deleteUsuario.php?id=<?= $user['id_usuario'] ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>

    <aside class="right-aside">
        <h2>Sobre o Adiministrador</h2>
        <p>Aqui você gerencia todos os usuários cadastrados.</p>
        <p>Você pode adicionar novos usuários, alterar dados de usuários e apagar dados de registros de usuários.</p>
        <p>Como Adiministrador, você tem o poder de promover novos moderadores.</p>
        <p>Utilize-se essa ferramenta com responsabilidade.</p>
    </aside>
</div>

<footer>
    <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
</footer>

<script src="scripts.js"></script>
</body>
</html>
