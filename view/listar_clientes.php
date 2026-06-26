<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Cliente.php';

$cliente = new Cliente();
$clientes = $cliente->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Clientes Cadastrados</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>👥 Clientes Cadastrados</h2>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

        <a href="cadastrar_cliente.php" class="btn btn-primary">
            Novo Cliente
        </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>CPF</th>
                <th>Nascimento</th>
                <th>Endereço</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($clientes as $c): ?>

            <tr>

                <td><?= $c['id'] ?></td>

                <td><?= $c['nome'] ?></td>

                <td><?= $c['email'] ?></td>

                <td><?= $c['telefone'] ?></td>

                <td><?= $c['cpf'] ?></td>

                <td><?= $c['data_nascimento'] ?></td>

                <td><?= $c['endereco'] ?></td>

                <td><?= $c['cidade'] ?></td>

                <td><?= $c['estado'] ?></td>

                <td><?= $c['criado_em'] ?></td>

                <td>

                    <div class="acoes">

                        <a class="btn btn-warning" href="editar_cliente.php?id=<?= $c['id'] ?>">
                            Editar
                        </a>

                        <a class="btn btn-danger"
                            href="../controller/ClienteController.php?acao=excluir&id=<?= $c['id'] ?>"
                            onclick="return confirm('Deseja realmente excluir este cliente?')">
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