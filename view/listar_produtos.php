<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Produto.php';

$produto = new Produto();
$produtos = $produto->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Produtos Cadastrados</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🍿 Produtos Cadastrados</h2>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

        <a href="cadastrar_produto.php" class="btn btn-primary">
            Novo Produto
        </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Imagem</th>
                <th>Ativo</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($produtos as $p): ?>

            <tr>

                <td><?= $p['id'] ?></td>

                <td><?= $p['nome'] ?></td>

                <td><?= $p['descricao'] ?></td>

                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>

                <td><?= $p['imagem'] ?></td>

                <td>
                    <?= $p['ativo'] ? 'Sim' : 'Não' ?>
                </td>

                <td>
                    <?= date('d/m/Y', strtotime($p['criado_em'])) ?>
                </td>

                <td>

                    <div class="acoes">

                        <a class="btn btn-warning" href="editar_produto.php?id=<?= $p['id'] ?>">
                            Editar
                        </a>

                        <a class="btn btn-danger"
                            href="../controller/ProdutoController.php?acao=excluir&id=<?= $p['id'] ?>"
                            onclick="return confirm('Deseja realmente excluir este produto?')">
                            Excluir
                        </a>

                    </div>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</body>

</html>