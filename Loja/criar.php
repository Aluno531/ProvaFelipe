<?php
session_start();
if(!isset($_SESSION['email']) || !isset($_SESSION['senha'])){
    header('Location: ../login.php');
    exit();
}
include_once('../config.php');

if(isset($_POST['submit'])){
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $imagem = "";

    
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png'];
        if(in_array($extensao, $permitidas)){
            $imagem = uniqid() . "." . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $imagem);
        }
    }

    $sql = "INSERT INTO produtos (nome, descricao, preco, quantidade, imagem)
            VALUES ('$nome', '$descricao', '$preco', '$quantidade', '$imagem')";
    $conexao->query($sql);
    header("Location: ./listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Cadastrar Novo Produto</h2>
    <form action="./criar.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descrição:</label>
            <textarea name="descricao" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Preço:</label>
            <input type="number" step="0.01" name="preco" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Quantidade:</label>
            <input type="number" name="quantidade" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Imagem:</label>
            <input type="file" name="imagem" class="form-control">
        </div>
        <button type="submit" name="submit" class="btn btn-success">Salvar</button>
        <a href="./listar.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>
</body>
</html>
