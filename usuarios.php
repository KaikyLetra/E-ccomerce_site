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
    <link rel="icon" href="Brace Cup new logo transparente.png" type="image/png">
</head>
<body>
<header>
    <div class="logo-container">
        <img src="Brace Cup new logo transparente.png" alt="Logo Brace & Cup" class="logo">
    </div>
    <div class="header-text">
        <h1>Brace & Cups</h1>
        <p>E-commerce</p>
    </div>
</header>

<nav>
    <ul>
        <li><a href="index.php">Início</a></li>
        <li><a href="carrinho.html"><img src="carrinho.png" alt="Carrinho" height="25px"></a></li>
    </ul>
    <ul>
        <li><a href="cadastro.php">Cadastra-se</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<div class="container">
    <aside class="left-aside">
        <h2>Mais informações</h2>
        <ul>
            <li><a href="sobreNos.html">Sobre nós</a></li>
            <li><a href="english.html">Ajuda</a></li>
            <li><a href="japanese.html">Redes sociais</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <section class="intro-section">
            <h2>Usuários cadastrados</h2>
        </section>

        <h2>Lista de Usuários</h2>
        <a href="adicionarUsuario.php" class="btn-add">Adicionar Usuário</a>

        <table class="tabela-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Admin</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($usuarios as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id_usuario']) ?></td>
                        <td><?= htmlspecialchars($user['nome']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['admin']) ?></td>
                        <td class="acoes">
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
