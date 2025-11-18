<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);

    if ($id > 0) {
        if (!isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id] = 1;
        } else {
            $_SESSION['carrinho'][$id]++;
        }
    }

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM produtos ORDER BY id ASC";
$result = $conexao->query($sql);

if (!$result) {
    die("Erro ao buscar produtos: " . $conexao->error);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>PIZZARIA POBIS - Cardápio</title>
    <link rel="stylesheet" href="estilo.css?v=<?php echo time(); ?>">
    <script src="script.js" defer></script>
</head>

<body>

<header class="cliente-header">
    <h1>🍕 PIZZARIA POBIS</h1>

    <a class="carrinho-btn" href="carrinho.php">
        🛒 Carrinho (<?php echo array_sum($_SESSION['carrinho']); ?>)
    </a>
</header>

<h2 class="titulo-cardapio">Cardápio</h2>

<div class="card-container">

<?php while ($pizza = $result->fetch_assoc()) { ?>

    <div class="card">

        <img src="<?php echo $pizza['imagem']; ?>" class="pizza-img">

        <h3><?php echo htmlspecialchars($pizza['nome']); ?></h3>

        <p class="preco">
            R$ <?php echo number_format($pizza['preco'], 2, ',', '.'); ?>
        </p>

        <a 
            href="index.php?add=<?php echo (int)$pizza['id']; ?>" 
            class="comprar-btn"
            onclick="return confirmarAdicionar('<?php echo addslashes($pizza['nome']); ?>')"
        >
            ➕ Adicionar ao Carrinho
        </a>

    </div>

<?php } ?>

</div>

</body>
</html>