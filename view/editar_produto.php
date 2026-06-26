<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Produto.php';

$produtoModel = new Produto();

$produto = $produtoModel->buscarPorId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🍿 Editar Produto</h2>

        <form action="../controller/ProdutoController.php?acao=editar" method="POST">

            <input type="hidden" name="id" value="<?= $produto['id'] ?>">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?= $produto['nome'] ?>" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao" value="<?= $produto['descricao'] ?>">
            </div>

            <div class="form-group">

                <label>Categoria</label>

                <select name="categoria" required>

                    <option value="Ingresso" <?= $produto['categoria'] == 'Ingresso' ? 'selected' : '' ?>>
                        Ingresso
                    </option>

                    <option value="Combo" <?= $produto['categoria'] == 'Combo' ? 'selected' : '' ?>>
                        Combo
                    </option>

                    <option value="Doces & Lanches" <?= $produto['categoria'] == 'Doces & Lanches' ? 'selected' : '' ?>>
                        Doces & Lanches
                    </option>

                </select>

            </div>

            <div class="form-group">
                <label>Preço</label>
                <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>
            </div>

            <div class="form-group">
                <label>Imagem</label>
                <input type="text" name="imagem" value="<?= $produto['imagem'] ?>">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Atualizar
                </button>

                <a href="listar_produtos.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>