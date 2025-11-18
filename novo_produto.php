<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Novo Produto</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<header><h1>Adicionar Produto</h1><a href="painel.php">Voltar</a></header>
<main>
    <form action="salvar_produto.php" method="post" enctype="multipart/form-data">
        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>Preço</label>
        <input type="number" step="0.01" name="preco" required>

        <label>Imagem (opcional)</label>
        <input type="file" name="imagem" accept="image/*">

        <button type="submit">Salvar</button>
    </form>
</main>
</body>
</html>