<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🍿 Cadastrar Produto</h2>

        <form action="../controller/ProdutoController.php?acao=cadastrar" method="POST">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao">
            </div>

            <div class="form-group">

                <label>Categoria</label>

                <select name="categoria" required>

                    <option value="">
                        Selecione uma categoria
                    </option>

                    <option value="Ingresso">
                        Ingresso
                    </option>

                    <option value="Combo">
                        Combo
                    </option>

                    <option value="Doces & Lanches">
                        Doces & Lanches
                    </option>

                </select>

            </div>

            <div class="form-group">
                <label>Preço</label>
                <input type="number" step="0.01" name="preco" required>
            </div>

            <div class="form-group">
                <label>Imagem</label>
                <input type="text" name="imagem" placeholder="combo-familia.jpg">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Cadastrar
                </button>

                <a href="listar_produtos.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>