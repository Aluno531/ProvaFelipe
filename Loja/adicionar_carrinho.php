<?php
session_start();
include_once('../config.php');

if (!isset($_GET['id'])) {
    header('Location: ./listar.php');
    exit;
}

$id = intval($_GET['id']);


$result = $conexao->query("SELECT * FROM produtos WHERE id = $id");
$produto = $result->fetch_assoc();

if (!$produto) {
    header('Location: ./listar.php');
    exit;
}

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}


if (isset($_SESSION['carrinho'][$id])) {
    
    if ($_SESSION['carrinho'][$id]['quantidade'] < $produto['quantidade']) {
        $_SESSION['carrinho'][$id]['quantidade']++;
    } else {
        echo "<script>alert('Estoque insuficiente!');window.location='listar.php';</script>";
        exit;
    }
} else {
    
    $_SESSION['carrinho'][$id] = [
        'nome' => $produto['nome'],
        'preco' => $produto['preco'],
        'quantidade' => 1
    ];
}

header('Location: ./carrinho.php');
exit;
?>
