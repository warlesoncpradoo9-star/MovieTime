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
    <title>Cadastrar Cliente</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>👥 Cadastrar Cliente</h2>

        <form action="../controller/ClienteController.php?acao=cadastrar" method="POST">

            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Digite o nome" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Digite o email" required>
            </div>

            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="telefone" placeholder="Digite o telefone">
            </div>

            <div class="form-group">
                <label>CPF</label>
                <input type="text" name="cpf" placeholder="Digite o CPF">
            </div>

            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento">
            </div>

            <div class="form-group">
                <label>Endereço</label>
                <input type="text" name="endereco" placeholder="Digite o endereço">
            </div>

            <div class="form-group">
                <label>Cidade</label>
                <input type="text" name="cidade" placeholder="Digite a cidade">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <input type="text" name="estado" maxlength="2" placeholder="ES">
            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary">
                    Cadastrar
                </button>

                <a href="listar_clientes.php" class="btn btn-danger">
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</body>

</html>