<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Servico.php';

$servicoModel = new Servico();

$servico = $servicoModel->buscarPorId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Serviço</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🎥 Editar Serviço</h2>

        <form action="../controller/ServicoController.php?acao=editar" method="POST">

            <input type="hidden" name="id" value="<?= $servico['id'] ?>">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?= $servico['nome'] ?>" required>
            </div>

            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao" value="<?= $servico['descricao'] ?>">
            </div>

            <div class="form-group">
                <label>Valor Estimado</label>
                <input type="number" step="0.01" name="valor_estimado" value="<?= $servico['valor_estimado'] ?>">
            </div>

            <div class="form-group">
                <label>Imagem</label>
                <input type="text" name="imagem" value="<?= $servico['imagem'] ?>">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Atualizar
                </button>

                <a href="listar_servicos.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>