<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="imagens/icones/carrinho.png" type="image/png">
</head>
<body>

<?php

include 'header.php';
include 'util.php';

$conn = conecta();


function ATUALIZAGRIDE($status)
{
    $total = 0;
    $items = $_SESSION['carrinho'] ?? [];

    echo "<h2>Carrinho de Compras</h2>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    echo "<tr>
            <th>Descrição</th>
            <th>Valor Unitário</th>
            <th>Quantidade</th>
            <th>Subtotal</th>
            <th>Ações</th>
          </tr>";

    foreach ($items as $id => $item) {
        if ($id === 'status') continue; // ignora status da sessão

        $descricao = $item['descricao'] ?? '';
        $val_unit = $item['val_unit'] ?? 0;
        $qtd = $item['qtdade'] ?? 0;
        $sub = $val_unit * $qtd;
        $total += $sub;

        echo "<tr>";
        echo "<td>{$descricao}</td>";
        echo "<td>R$ " . number_format($val_unit, 2, ',', '.') . "</td>";
        echo "<td>{$qtd}</td>";
        echo "<td>R$ " . number_format($sub, 2, ',', '.') . "</td>";

        if ($status == "CARRINHO") {
            echo "<td>
                    <a href='?operacao=INCLUIR&id_produto={$id}'>[ + ]</a> |
                    <a href='?operacao=EXCLUIR&id_produto={$id}'>[ - ]</a>
                  </td>";
        } else {
            echo "<td>Compra finalizada</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
    echo "<p><strong>Total: R$ " . number_format($total, 2, ',', '.') . "</strong></p>";

    if ($total > 0 && $status == "CARRINHO") {
        echo "<p><a href='?operacao=FECHAR'><button>Fechar Compra</button></a></p>";
    } elseif ($total == 0) {
        echo "<p>Carrinho vazio.</p>";
    }
}

$session_id = session_id();
$operacao = $_GET['operacao'] ?? '';
$id_produto = $_GET['id_produto'] ?? null;
$status = $_SESSION['carrinho']['status'] ?? "CARRINHO";
$quantidade = $_SESSION['carrinho'][$id_produto]['qtdade'] ?? 0;

if ($operacao == 'INCLUIR' && $id_produto) {
    if ($quantidade == 0) {
        $stmt = $conn->prepare("SELECT id_produto, nome, valor_unitario FROM produto WHERE id_produto = ?");
        $stmt->execute([$id_produto]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            $_SESSION['carrinho'][$id_produto] = [
                'descricao' => $produto['nome'],
                'val_unit' => $produto['valor_unitario'],
                'qtdade' => 1,
                'id_produto' => $produto['id_produto']
            ];
        }
    } else {
        $_SESSION['carrinho'][$id_produto]['qtdade'] = $quantidade + 1;
    }

    ATUALIZAGRIDE($status);
}

// EXCLUIR ITEM
elseif ($operacao == 'EXCLUIR' && $id_produto) {
    if ($quantidade > 1) {
        $_SESSION['carrinho'][$id_produto]['qtdade'] = $quantidade - 1;
    } else {
        unset($_SESSION['carrinho'][$id_produto]);
    }

    ATUALIZAGRIDE($status);
}

// FECHAR COMPRA
elseif ($operacao == 'FECHAR') {
    $status = "reservado";
    $_SESSION['carrinho']['status'] = $status;
    $hoje = date('Y-m-d H:i:s');

    try {
        $conn->beginTransaction();

        // Inserir compra
        $stmt = $conn->prepare("INSERT INTO compra (sessao, data, status) VALUES (?, ?, ?)");
        $stmt->execute([$session_id, $hoje, $status]);
        $id_compra = $conn->lastInsertId("compra_id_compra_seq");

        // Inserir itens
        foreach ($_SESSION['carrinho'] as $id => $item) {
            if ($id === 'status') continue;

            $stmt = $conn->prepare("INSERT INTO compra_produto (fk_produto, valor_unitario, quantidade, fk_compra)
                                    VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $item['id_produto'],
                $item['val_unit'],
                $item['qtdade'],
                $id_compra
            ]);
        }

        $conn->commit();
        echo "<p><strong>Compra finalizada com sucesso!</strong></p>";

    } catch (Exception $e) {
        $conn->rollBack();
        echo "<p>Erro ao finalizar compra: " . $e->getMessage() . "</p>";
    }

    ATUALIZAGRIDE($status);
}

// SEM OPERAÇÃO (exibe carrinho)
else {
    ATUALIZAGRIDE($status);
}
?>

<main class="cart-container">
    <h1 class="cart-title">Carrinho</h1>
    <p>Visualize os produtos que você adicionou e finalize a compra.</p>

    <a href="index.php" class="cart-back">Voltar para o início</a>
</main>

<?php include 'footer.php'; ?>

</body>
</html>