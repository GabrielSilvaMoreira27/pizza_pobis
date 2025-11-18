<?php
session_start();
include('conexao.php');
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); exit;
}

$nome = $conexao->real_escape_string($_POST['nome'] ?? '');
$preco = (float)($_POST['preco'] ?? 0);

$imagemPath = null;
if (!empty($_FILES['imagem']['name'])) {
    $uploadDir = 'uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $tmp = $_FILES['imagem']['tmp_name'];
    $novoNome = $uploadDir . '/' . time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/','',basename($_FILES['imagem']['name']));
    if (move_uploaded_file($tmp, $novoNome)) {
        $imagemPath = $conexao->real_escape_string($novoNome);
    }
}

$stmt = $conexao->prepare("INSERT INTO produtos (nome, preco, imagem) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $nome, $preco, $imagemPath);
$stmt->execute();
$stmt->close();

header("Location: painel.php");
exit;
?>