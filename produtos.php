<?php
include "util.php";
$conn = conecta();

// Busca usuários
$stmt = $conn->query("SELECT * FROM produto");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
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
            <h2>Produtos</h2>
        </section>

        <h2>Lista de Produtos</h2>
        <a href="adicionarProduto.php" class="btn-add">Adicionar Produto</a>

        <table class="tabela-usuarios tabela-responsiva">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>DESCRIÇÃO</th>
                    <th>VARIANTE</th>
                    <th>COR</th>
                    <th>VALOR UNITÁRIO</th>
                    <th>EXCLUIDO</th>
                    <th>DATA DE EXCLUSAO</th>
                    <th>IMAGEM</th>
                    <th>AÇÕES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($produtos as $produto): ?>
                    <tr>
                        <td hidden><?= $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $produto['nome']); // remove espaços/acentos
                                        $varExtensaoPadrao = 'jpg';
                                        $id = $produto['id_produto'];
                                        $imagem = $imagem = $produto['imagem'];?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['id_produto']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['nome']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['descricao']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['variante']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['cor']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['valor_unitario']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['excluido']) ?></td>
                        <td style="font-weight: bold;"><?= htmlspecialchars($produto['data_exclusao']) ?></td>
                        <td style="font-weight: bold;"><img src='<?= $imagem?>' width=80></td>
                        <td class="acoes">
                            <a href="alterarProduto.php?id=<?= $produto['id_produto'] ?>" class="btn-edit">Editar</a>
                            <a href="deleteProduto.php?id=<?= $produto['id_produto'] ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>

    <aside class="right-aside">
        <h2>Sobre o Adiministrador</h2>
        <p>Aqui você gerencia todos os produtos registrados.</p>
        <p>Você pode adicionar novos produtos, alterar produtos e apagar dados de registros de produtos.</p>
        <p>Como Adiministrador, você tem o poder de desativar um produto de estoque.</p>
        <p>Utilize-se essa ferramenta com responsabilidade.</p>
    </aside>
</div>

<footer>
    <p>&copy; Site produzido pela Brace & Cups. Integrantes: Kaiky Letra, João Guilherme, José Ricardo, Henri Alessandro e Arthur Augusto. Todos os direitos reservados.</p>
</footer>

<script src="scripts.js"></script>
</body>
</html>
