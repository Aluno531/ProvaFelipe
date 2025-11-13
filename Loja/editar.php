<?php
session_start();
if(!isset($_SESSION['email']) || !isset($_SESSION['senha'])){
    header('Location: ../login.php');
    exit();
}
include_once('../config.php');

$id = $_GET['id'];
$result = $conexao->query("SELECT * FROM produtos WHERE id = $id");
$produto = $result->fetch_assoc();

if(isset($_POST['update'])){
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $imagem = $produto['imagem'];

    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png'];
        if(in_array($extensao, $permitidas)){
            if(!empty($imagem) && file_exists("uploads/".$imagem)){
                unlink("uploads/".$imagem);
            }
            $imagem = uniqid() . "." . $extensao;
            move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $imagem);
        }
    }

    $sql = "UPDATE produtos SET nome='$nome', descricao='$descricao', preco='$preco', quantidade='$quantidade', imagem='$imagem' WHERE id=$id";
    $conexao->query($sql);
    header("Location: ./listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Produto</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= $produto['nome'] ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Descrição:</label>
            <textarea name="descricao" class="form-control"><?= $produto['descricao'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Preço:</label>
            <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Quantidade:</label>
            <input type="number" name="quantidade" value="<?= $produto['quantidade'] ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Imagem Atual:</label><br>
            <?php if(!empty($produto['imagem'])): ?>
                <img src="uploads/<?= $produto['imagem'] ?>" width="100" style="object-fit:cover;">
            <?php else: ?>
                <span class="text-muted">Sem imagem</span>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label>Nova Imagem:</label>
            <input type="file" name="imagem" class="form-control">
        </div>
        <button type="submit" name="update" class="btn btn-primary">Salvar Alterações</button>
        <a href="./listar.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
