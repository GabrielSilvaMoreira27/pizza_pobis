<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_GET['del'])) {
    $idRem = intval($_GET['del']);
    if (isset($_SESSION['carrinho'][$idRem])) {
        unset($_SESSION['carrinho'][$idRem]);
    }

    header("Location: carrinho.php");
    exit;
}

$itens = [];
$total = 0.0;

if (!empty($_SESSION['carrinho'])) {

    $ids = array_keys($_SESSION['carrinho']);
    $ids = array_map('intval', $ids);
    $in = implode(',', $ids);

    if (!empty($in)) {
        $sql = "SELECT * FROM produtos WHERE id IN ($in)";
        $res = $conexao->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $id = (int)$row['id'];
                $qtd = $_SESSION['carrinho'][$id] ?? 1;
                $subtotal = $row['preco'] * $qtd;
                $total += $subtotal;
                $row['qtd'] = $qtd;
                $row['subtotal'] = $subtotal;
                $itens[] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Carrinho - PIZZARIA POBIS</title>
    <link rel="stylesheet" href="estilo.css?v=<?php echo time(); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>

<header class="cliente-header">
    <h1>🛒 Seu Carrinho</h1>
    <div class="links"><a class="painel-btn" href="index.php">← Voltar ao Cardápio</a></div>
</header>

<div class="carrinho-container">
    <?php if (empty($itens)): ?>
        <h2 style="text-align:center; margin-top:20px;">Seu carrinho está vazio 😢</h2>
    <?php else: ?>
        <table class="carrinho-table">
            <tr>
                <th>Pizza</th>
                <th>Qtd</th>
                <th>Preço</th>
                <th>Subtotal</th>
                <th>Ação</th>
            </tr>
            <?php foreach ($itens as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['nome']); ?></td>
                <td><?php echo (int)$p['qtd']; ?></td>
                <td>R$ <?php echo number_format($p['preco'],2,',','.'); ?></td>
                <td>R$ <?php echo number_format($p['subtotal'],2,',','.'); ?></td>
                <td>
                    <a class="btn" style="background:#b30000;"
                       href="carrinho.php?del=<?php echo (int)$p['id']; ?>"
                       onclick="return confirmarRemover('<?php echo addslashes($p['nome']); ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h2 class="total-final">Total: R$ <?php echo number_format($total,2,',','.'); ?></h2>

        <div style="text-align:center; margin-top:20px;">
            <a class="btn" href="index.php">Continuar Comprando</a>
            <a class="btn" style="background:green;" href="compra.php">Finalizar Compra</a>
        </div>
    <?php endif; ?>
</div>

<script src="script.js"></script>
</body>
</html>