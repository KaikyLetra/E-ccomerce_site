<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="imagens/icones/carrinho.png" type="image/png">
</head>
<body>

<?php
include 'util.php';
include 'header.php';

$conn = conecta();

$idSessao = session_id();
$idUsuario = $_SESSION['id_usuario'] ?? null;

// Inicializa o carrinho na sessão
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

/**
 * Retorna o estoque atual (somatório de entrada.quantidade)
 */
        function obterEstoque(PDO $conn, int $idProduto): int {
            $sql = "
                SELECT 
                    COALESCE(e.estoque_inicial, 0) - COALESCE(c.total_comprado, 0) AS estoque_atual
                FROM produto p
                LEFT JOIN (
                    SELECT fk_produto, SUM(quantidade) AS estoque_inicial
                    FROM entrada
                    GROUP BY fk_produto
                ) e ON e.fk_produto = p.id_produto
                LEFT JOIN (
                    SELECT cp.fk_produto, SUM(cp.quantidade) AS total_comprado
                    FROM compra_produto cp
                    JOIN compra co ON co.id_compra = cp.fk_compra
                    WHERE co.status = 'entregue'
                    GROUP BY cp.fk_produto
                ) c ON c.fk_produto = p.id_produto
                WHERE p.id_produto = :idProduto
                LIMIT 1
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':idProduto', $idProduto, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetchColumn(); // pega só o valor do estoque_atual
            return $resultado !== false ? (int)$resultado : 0;
        }

// --- OPERAÇÕES (manter a lógica existente) ---
if (isset($_GET['operacao'])) {
    $operacao = $_GET['operacao'];
    $idProduto = isset($_GET['id_produto']) ? intval($_GET['id_produto']) : null;

    switch ($operacao) {
        case 'INCLUIR':
            if ($idProduto) {
                $estoque = obterEstoque($conn, $idProduto);
                $qtdAtual = $_SESSION['carrinho'][$idProduto]['quantidade'] ?? 0;
                $novo = $qtdAtual + 1;

                if ($novo > $estoque) {
                    $_SESSION['mensagem'] = $estoque > 0
                        ? "Limite de estoque atingido. Disponível: {$estoque} unidade(s)."
                        : "Produto sem estoque no momento.";
                    header("Location: carrinho.php");
                    exit;
                }

                if (isset($_SESSION['carrinho'][$idProduto])) {
                    $_SESSION['carrinho'][$idProduto]['quantidade']++;
                } else {
                    $varSQL = "SELECT * FROM produto WHERE id_produto = :id_produto";
                    $select = $conn->prepare($varSQL);
                    $select->bindParam(':id_produto', $idProduto, PDO::PARAM_INT);
                    $select->execute();
                    $produto = $select->fetch(PDO::FETCH_ASSOC);

                    if ($produto) {
                        $_SESSION['carrinho'][$idProduto] = [
                            'id_produto' => (int)$produto['id_produto'],
                            'nome' => $produto['nome'],
                            'valor_unitario' => (float)$produto['valor_unitario'],
                            'quantidade' => 1
                        ];
                    }
                }
            }
            break;

        case 'EXCLUIR':
            if ($idProduto && isset($_SESSION['carrinho'][$idProduto])) {
                unset($_SESSION['carrinho'][$idProduto]);
            }
            break;

        case 'AUMENTAR':
            if ($idProduto && isset($_SESSION['carrinho'][$idProduto])) {
                $estoque = obterEstoque($conn, $idProduto);
                $qtdAtual = $_SESSION['carrinho'][$idProduto]['quantidade'];
                $novo = $qtdAtual + 1;
                if ($novo > $estoque) {
                    $_SESSION['mensagem'] = $estoque > 0
                        ? "Limite de estoque atingido. Disponível: {$estoque} unidade(s)."
                        : "Produto sem estoque no momento.";
                    header("Location: carrinho.php");
                    exit;
                }
                $_SESSION['carrinho'][$idProduto]['quantidade'] = $novo;
            }
            break;

        case 'DIMINUIR':
            if ($idProduto && isset($_SESSION['carrinho'][$idProduto])) {
                $_SESSION['carrinho'][$idProduto]['quantidade']--;
                if ($_SESSION['carrinho'][$idProduto]['quantidade'] <= 0) {
                    unset($_SESSION['carrinho'][$idProduto]);
                }
            }
            break;

        case 'LIMPAR':
            $_SESSION['carrinho'] = [];
            $_SESSION['mensagem'] = "Carrinho limpo com sucesso!";
            header("Location: carrinho.php");
            exit;
            break;

        case 'FECHAR':
            if (!$idUsuario) {
                $_SESSION['mensagem'] = "⚠ Você precisa estar logado para finalizar a compra!";
                header("Location: carrinho.php");
                exit;
            }
            if (empty($_SESSION['carrinho'])) {
                $_SESSION['mensagem'] = "Seu carrinho está vazio!";
                header("Location: carrinho.php");
                exit;
            }

            try {
                $conn->beginTransaction();

                // Verifica estoque antes de registrar compra
                foreach ($_SESSION['carrinho'] as $item) {
                    $fk = (int)$item['id_produto'];
                    $qtdDesejada = (int)$item['quantidade'];
                    $estoque = obterEstoque($conn, $fk);
                    if ($qtdDesejada > $estoque) {
                        $conn->rollBack();
                        $_SESSION['mensagem'] = "Estoque insuficiente para '{$item['nome']}'. Disponível: {$estoque}. Você pediu: {$qtdDesejada}.";
                        header("Location: carrinho.php");
                        exit;
                    }
                }

                // Insere a compra
                $status = 'reservado';
                $varSQL = "INSERT INTO compra (sessao, fk_usuario, status, data)
                           VALUES (:sessao, :fk_usuario, :status, CURRENT_TIMESTAMP)";
                $insertCompra = $conn->prepare($varSQL);
                $insertCompra->bindParam(':sessao', $idSessao);
                $insertCompra->bindParam(':fk_usuario', $idUsuario);
                $insertCompra->bindParam(':status', $status);
                $insertCompra->execute();
                $idCompra = $conn->lastInsertId();

                // Insere os produtos da compra
                $varSQL = "INSERT INTO compra_produto (fk_produto, fk_compra, quantidade, valor_unitario)
                           VALUES (:fk_produto, :fk_compra, :quantidade, :valor_unitario)";
                $insertItem = $conn->prepare($varSQL);

                foreach ($_SESSION['carrinho'] as $item) {
                    $fk_prod = (int)$item['id_produto'];
                    $qtd = (int)$item['quantidade'];
                    $valor = (float)$item['valor_unitario'];

                    // compra_produto
                    $insertItem->bindParam(':fk_produto', $fk_prod, PDO::PARAM_INT);
                    $insertItem->bindParam(':fk_compra', $idCompra, PDO::PARAM_INT);
                    $insertItem->bindParam(':quantidade', $qtd, PDO::PARAM_INT);
                    $insertItem->bindParam(':valor_unitario', $valor);
                    $insertItem->execute();

                    
                    // Atualiza estoque (subtrai quantidade)
                    $estoqueAtual = obterEstoque($conn, $fk_prod);
                    $novoEstoque = max(0, $estoqueAtual - $qtd);

                    // A lógica de atualização de estoque com UPDATE na tabela de ENTRADA é incomum e pode levar a erros de concorrência. 
                    // Uma forma mais segura seria registrar uma nova saída. Por ora, mantenho a lógica original do seu código.

                    $varAtualiza = "INSERT INTO entrada (fk_produto, quantidade, custo_unitario)
                                    VALUES
                                    ($fk_prod, $qtd, $valor)";
                    $insert = $conn->prepare($varAtualiza);
                    $insert->execute();
                }

                $conn->commit();
                $_SESSION['carrinho'] = [];
                $_SESSION['mensagem'] = "✅ Compra finalizada com sucesso! Estoque atualizado.";
                header("Location: carrinho.php");
                exit;

            } catch (Exception $e) {
                $conn->rollBack();
                $_SESSION['mensagem'] = "Erro ao finalizar compra: " . $e->getMessage();
                header("Location: carrinho.php");
                exit;
            }
            break;
    }
}
?>

<main class="main-content cart-page-content">
    
    <div class="cart-container">
        <h1 class="cart-title">Carrinho</h1>
        
        <?php if (empty($_SESSION['carrinho'])): ?>
            <p class="empty-cart">O carrinho está vazio.</p>
        <?php else: ?>
            
            <?php
            $totalGeral = 0;
            foreach ($_SESSION['carrinho'] as $item):
                if (!is_array($item)) continue;

                $quantidade = $item['quantidade'] ?? 0;
                $valorUnitario = $item['valor_unitario'] ?? 0;
                $totalItem = $quantidade * $valorUnitario;
                $totalGeral += $totalItem;

                $nomeProduto = $item['nome'] ?? 'Produto sem nome';
                // Adaptação da URL da imagem
                $nomeSanitizado = preg_replace('/[^A-Za-z0-9]/', '', $nomeProduto);
                $idProduto = $item['id_produto'] ?? 0;
                $caminhoImagem = "imagens/produtos/{$nomeSanitizado}{$idProduto}.jpg";
            ?>
            
            <div class="cart-item">
                <div class="cart-img-box">
                    <?php if (file_exists($caminhoImagem)): ?>
                        <img src="<?= $caminhoImagem ?>" alt="<?= htmlspecialchars($nomeProduto) ?>" class="cart-img">
                    <?php else: ?>
                        <div style="font-size: 80px; line-height: 1; margin: 10px;">☕</div> 
                    <?php endif; ?>
                </div>

                <div class="cart-info">
                    
                    <div class="cart-info-box">
                        <?= htmlspecialchars($nomeProduto) ?>
                        <br>
                        (R$ <?= number_format($valorUnitario, 2, ',', '.') ?>)
                        
                        <a href="carrinho.php?operacao=EXCLUIR&id_produto=<?= $idProduto ?>" 
                           style="float: right; color: red; text-decoration: none; font-size: 1.2em; margin-left: 10px;">&times;</a>
                    </div>
                    
                    <div class="cart-info-box">
                        <span>QTD: <?= $quantidade ?></span>
                        
                        <a href="carrinho.php?operacao=DIMINUIR&id_produto=<?= $idProduto ?>" class="btn-comum" style="padding: 5px 10px; font-size: 0.8em;">−</a>
                        <a href="carrinho.php?operacao=AUMENTAR&id_produto=<?= $idProduto ?>" class="btn-comum" style="padding: 5px 10px; font-size: 0.8em;">+</a>
                    </div>

                    <div class="cart-info-box" style="background-color: #d1b1a7; color: #402E2A;">
                        Total Item: R$ <?= number_format($totalItem, 2, ',', '.') ?>
                    </div>
                </div>
            </div>
            
            <?php endforeach; ?>

            <h3 style="margin-top: 20px; color: #000; font-size: 1.5em;">Total Geral: R$ <?= number_format($totalGeral, 2, ',', '.') ?></h3>

            <div class="cart-actions">
                <a href="carrinho.php?operacao=FECHAR" class="btn-finalizar">✅ Fechar Compra</a>
                <a href="#" class="privacy">Termos de privacidade</a>
            </div>

            <div class="cart-actions" style="margin-top: 30px;">
                <a href="carrinho.php?operacao=LIMPAR" class="btn-comum" style="background-color: #c0392b; color: white;">✖ Limpar Carrinho</a>
                <a href="canecas.php" class="btn-comum">Voltar para canecas</a>
                <a href="pulseiras.php" class="btn-comum">Voltar para pulseiras</a>
            </div>
            
            <a href="index.php" class="cart-back">Voltar para o início</a>

        <?php endif; ?>
    </div>

</main>

<div id="popup-overlay" class="popup-overlay" style="display:none;">
    <div class="popup-box">
        <span class="popup-close" onclick="closePopup()">&times;</span>
        <h2>Mensagem</h2>
        <p id="popup-message">...</p>
    </div>
</div>

<script>
function showPopup(message) {
    const popup = document.getElementById('popup-overlay');
    const msg = document.getElementById('popup-message');
    msg.textContent = message;
    popup.style.display = 'flex';
    setTimeout(() => popup.style.display = 'none', 4000);
}

function closePopup() {
    document.getElementById('popup-overlay').style.display = 'none';
}

<?php
if (isset($_SESSION['mensagem'])) {
    echo "document.addEventListener('DOMContentLoaded', () => { showPopup(" . json_encode($_SESSION['mensagem']) . "); });";
    unset($_SESSION['mensagem']);
}
?>
</script>

<?php include 'footer.php'; ?>
</body>
</html>