<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="icon" href="imagens/icones/Brace Cup new logo transparente.png" type="image/png">
</head>
<body>

<?php
include "util.php";
include "header.php";
$conn = conecta();

$idSessao = session_id();
$idUsuario = $_SESSION['id_usuario'];

// Busca compras
$stmt = $conn->query("SELECT c.id_compra, p.imagem, p.nome, cp.quantidade, cp.valor_unitario, 
	(cp.quantidade * cp.valor_unitario) AS valor_total, c.status 
    FROM compra c 
        LEFT JOIN compra_produto cp
    ON c.id_compra = cp.fk_compra
        LEFT JOIN produto p
    ON cp.fk_produto = p.id_produto
    WHERE c.fk_usuario = $idUsuario");
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    
    <main class="main-content">
        <section class="intro-section">
            <h2>Compras</h2>
        </section>
        <?php
            if ($compras == null):
        ?>
            <div class="cart-container">
                <p class="empty-cart">Parece que não há nenhum produto comprado.</p>
                <a href="index.php" class="cart-back">Voltar para a página inicial</a>
            </div>
        <?php
            else:
        ?>
        <table class='tabela-usuarios tabela-responsiva'>
            <tbody>
                <?php foreach($compras as $compra): ?>
                    <tr>
                        <?php
                            $idCompra = $compra['id_compra'];
                            $imagem = $compra['imagem'];
                            $nome = $compra['nome'];
                            $quantidade = $compra['quantidade'];
                            $valorUnitario = $compra['valor_unitario'];
                            $valorTotal = $compra['valor_total'];
                            $status = $compra['status'];
                        ?>
                        <td style="font-weight: bold;">Id compra: <?= htmlspecialchars($idCompra) ?></td>
                        <td style="font-weight: bold;"><img src='<?= $imagem?>' width=80></td>
                        <td style="font-weight: bold;">Nome: <?= htmlspecialchars($nome) ?></td>
                        <td style="font-weight: bold;">Quantidade: <?= htmlspecialchars($quantidade) ?></td>
                        <td style="font-weight: bold;">Valor unitário: R$<?= htmlspecialchars($valorUnitario) ?></td>
                        <td style="font-weight: bold;">Valor Total: R$<?= htmlspecialchars($valorTotal) ?></td>
                        <td style="font-weight: bold;">Status: <?= htmlspecialchars($status) ?></td>                        
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif;?>
    </main>
</div>
    <?php include "footer.php"; ?>

</body>
</html>