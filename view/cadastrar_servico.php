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
    <title>Cadastrar Serviço</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🎥 Cadastrar Serviço</h2>

        <form action="../controller/ServicoController.php?acao=cadastrar" method="POST">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao">
            </div>

            <div class="form-group">
                <label>Valor Estimado</label>
                <input type="number" step="0.01" name="valor_estimado">
            </div>

            <div class="form-group">
                <label>Imagem</label>
                <input type="text" name="imagem" placeholder="premium.jpg">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Cadastrar
                </button>

                <a href="listar_servicos.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>