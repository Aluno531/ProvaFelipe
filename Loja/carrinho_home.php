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
    <title>Loja de Camisetas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="sistema.php">Sistema</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="listar.php">Estoque</a></li>
        <li class="nav-item"><a class="nav-link" href="carrinho.php">Carrinho</a></li>
        <li class="nav-item"><a class="nav-link" href="./logout.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4 text-center"> Loja Tem de tudo</h2>
    <div class="row">
        <?php while($produto = $result->fetch_assoc()): ?>
            <?php if ($produto['quantidade'] > 0): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($produto['imagem']): ?>
                       <div class="text-center">
                    <img src="uploads/<?= $produto['imagem'] ?>" width="200" height="200" class="img-fluid rounded">
                    </div>

                    <?php else: ?>
                        <img src="https://via.placeholder.com/200x200?text=Sem+Imagem" class="card-img-top" alt="Sem imagem">
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $produto['nome'] ?></h5>
                        <p class="card-text"><?= $produto['descricao'] ?></p>
                        <p><strong>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></strong></p>
                        <a href="adicionar_carrinho.php?id=<?= $produto['id'] ?>" class="btn btn-success">Adicionar ao Carrinho</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
