<?php
session_start();
if(!isset($_SESSION['email']) || !isset($_SESSION['senha'])){
    header('Location: ../login.php');
    exit();
}
include_once('../config.php');

$result = $conexao->query("SELECT * FROM produtos");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estoque de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="sistema.php">Sistema</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../Sistema.php">Voltar Para o Sitema de login</a></li>
        <li class="nav-item"><a class="nav-link" href="./criar.php">Adicionar Produto</a></li>
        <li class="nav-item"><a class="nav-link" href="./logout.php">Sair</a></li>
        <li class="nav-item"><a class="nav-link" href="./carrinho_home.php">Loja</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-3">Estoque de Produtos</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Imagem</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($produto = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $produto['id'] ?></td>
                <td><?= $produto['nome'] ?></td>
                <td><?= $produto['descricao'] ?></td>
                <td>
            <?php if(!empty($produto['imagem'])): ?>
            <img src="uploads/<?= $produto['imagem'] ?>" width="60" height="60" style="object-fit:cover;">
            <?php else: ?>
            <span class="text-muted">Sem imagem</span>
            <?php endif; ?>
            </td>
                <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                <td><?= $produto['quantidade'] ?></td>
                <td>
                    <a href="./editar.php?id=<?= $produto['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="./remover.php?id=<?= $produto['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Remover</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
