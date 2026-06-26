<?php

session_start();

$carrinho = $_SESSION['carrinho'] ?? [];

$total = 0;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Carrinho</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🛒 Meu Carrinho</h2>

        <a href="../index.php" class="btn btn-primary">
            Continuar Comprando
        </a>

        <br><br>

        <table>

            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($carrinho as $indice => $produto): ?>

            <?php $total += $produto['preco']; ?>

            <tr>

                <td><?= $produto['nome'] ?></td>

                <td><?= $produto['categoria'] ?></td>

                <td>
                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                </td>

                <td>

                    <a class="btn btn-danger"
                        href="../controller/CarrinhoController.php?acao=remover&indice=<?= $indice ?>">
                        Remover
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        </table>

        <br>

        <h3>
            Total:
            R$ <?= number_format($total, 2, ',', '.') ?>
        </h3>

    </div>

</body>

</html>