<?php
session_start();
if(!isset($_SESSION['email']) || !isset($_SESSION['senha'])){
    header('Location: ../login.php');
    exit();
}

include_once('../config.php');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Ações de adicionar/remover itens do carrinho
if (isset($_GET['acao']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    
    $sql = $conexao->query("SELECT * FROM produtos WHERE id = $id");
    $produto = $sql->fetch_assoc();

    if ($produto) {
        $estoque = $produto['quantidade'];

        // Se o produto ainda não estiver no carrinho, adiciona
        if (!isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id] = [
                'nome' => $produto['nome'],
                'preco' => $produto['preco'],
                'quantidade' => 0
            ];
        }

        // Adiciona 1 unidade (se ainda houver no estoque)
        if ($_GET['acao'] === 'add') {
            if ($_SESSION['carrinho'][$id]['quantidade'] < $estoque) {
                $_SESSION['carrinho'][$id]['quantidade']++;
            } else {
                echo "<script>alert('Não há mais unidades disponíveis em estoque!');</script>";
            }
        }

        // Remove 1 unidade
        elseif ($_GET['acao'] === 'remove') {
            if ($_SESSION['carrinho'][$id]['quantidade'] > 1) {
                $_SESSION['carrinho'][$id]['quantidade']--;
            } else {
                unset($_SESSION['carrinho'][$id]);
            }
        }
    }

    header("Location: carrinho.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="listar.php">Estoque</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="./carrinho_home.php">Voltar</a></li>
        <li class="nav-item"><a class="nav-link" href="./logout.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Carrinho de Compras</h2>
    <table class="table table-bordered table-striped mt-3 text-center">
        <thead class="table-dark">
            <tr>
                <th>Produto</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $total = 0;
        if (!empty($_SESSION['carrinho'])):
            foreach ($_SESSION['carrinho'] as $id => $item): 
                $subtotal = $item['preco'] * $item['quantidade'];
                $total += $subtotal;
        ?>
            <tr>
                <td><?= htmlspecialchars($item['nome']) ?></td>
                <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                <td><?= $item['quantidade'] ?></td>
                <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                <td>
                    <a href="?acao=remove&id=<?= $id ?>" class="btn btn-danger btn-sm">-</a>
                    <a href="?acao=add&id=<?= $id ?>" class="btn btn-success btn-sm">+</a>
                </td>
            </tr>
        <?php 
            endforeach;
        else:
        ?>
            <tr><td colspan="5">Seu carrinho está vazio.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <h4>Total: R$ <?= number_format($total, 2, ',', '.') ?></h4>

    <form method="POST" action="">
        <button type="submit" name="finalizar" class="btn btn-success mt-3">Finalizar Compra</button>
    </form>

    <?php
if (isset($_POST['finalizar'])) {
    if (!empty($_SESSION['carrinho'])) {
        foreach ($_SESSION['carrinho'] as $id => $item) {
            
            $conexao->query("UPDATE produtos SET quantidade = quantidade - {$item['quantidade']} WHERE id = $id");
        }
        $_SESSION['carrinho'] = []; 
        echo "<script>alert('Compra finalizada com sucesso!');window.location='./carrinho_home.php';</script>";
    } 
    
  else {
    echo "<script>
        alert('Você não selecionou nada pra compra, ué! Como quer finalizar a compra?');
        window.location.href = './carrinho_home.php';
    </script>";
}

}
?>
</div>
</body>
</html>
