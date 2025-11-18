<?php
include('conexao.php');

if (!isset($_GET['id'])) {
    die("ID não informado.");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM carrinho WHERE id = $id";

if ($conexao->query($sql)) {
    header("Location: carrinho.php");
    exit;
} else {
    die("Erro ao remover: " . $conexao->error);
}
?>