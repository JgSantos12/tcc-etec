<?php
include_once "config.php";
session_start();

// Verifica se é admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID da categoria não informado.");
}

$id = intval($_GET['id']);

// Confirma se não há produtos vinculados
$check = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM produtos WHERE id_categoria = $id");
$row = mysqli_fetch_assoc($check);

if ($row['total'] > 0) {
    $_SESSION['flash'] = ['mensagem' => "❌ Não é possível excluir esta categoria pois há produtos vinculados a ela."];
    header("Location: lista_categorias.php");
    exit;
}

// Tenta excluir
$sql = "DELETE FROM categorias WHERE id_categoria = $id";
if (mysqli_query($conexao, $sql)) {
    $_SESSION['flash'] = ['mensagem' => "✅ Categoria excluída com sucesso!"];
    header("Location: lista_categorias.php");
    exit;
} else {
    $_SESSION['flash'] = ['mensagem' => "❌ Erro ao excluir categoria: " . mysqli_error($conexao)];
    header("Location: lista_categorias.php");
    exit;
}
?>
