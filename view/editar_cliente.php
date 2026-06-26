<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Cliente.php';

$clienteModel = new Cliente();

$cliente = $clienteModel->buscarPorId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>✏️ Editar Cliente</h2>

        <form action="../controller/ClienteController.php?acao=editar" method="POST">

            <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?= $cliente['nome'] ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $cliente['email'] ?>" required>
            </div>

            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="telefone" value="<?= $cliente['telefone'] ?>">
            </div>

            <div class="form-group">
                <label>CPF</label>
                <input type="text" name="cpf" value="<?= $cliente['cpf'] ?>">
            </div>

            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento" value="<?= $cliente['data_nascimento'] ?>">
            </div>

            <div class="form-group">
                <label>Endereço</label>
                <input type="text" name="endereco" value="<?= $cliente['endereco'] ?>">
            </div>

            <div class="form-group">
                <label>Cidade</label>
                <input type="text" name="cidade" value="<?= $cliente['cidade'] ?>">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <input type="text" name="estado" maxlength="2" value="<?= $cliente['estado'] ?>">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Atualizar
                </button>

                <a href="listar_clientes.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>