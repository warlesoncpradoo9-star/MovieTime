<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Servico.php';

$servico = new Servico();
$servicos = $servico->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Serviços Cadastrados</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>🎥 Serviços Cadastrados</h2>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

        <a href="cadastrar_servico.php" class="btn btn-primary">
            Novo Serviço
        </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Imagem</th>
                <th>Ativo</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($servicos as $s): ?>

            <tr>

                <td><?= $s['id'] ?></td>

                <td><?= $s['nome'] ?></td>

                <td><?= $s['descricao'] ?></td>

                <td>
                    R$ <?= number_format($s['valor_estimado'], 2, ',', '.') ?>
                </td>

                <td><?= $s['imagem'] ?></td>

                <td><?= $s['ativo'] ? 'Sim' : 'Não' ?></td>

                <td>
                    <?= date('d/m/Y', strtotime($s['criado_em'])) ?>
                </td>

                <td>

                    <div class="acoes">

                        <a class="btn btn-warning" href="editar_servico.php?id=<?= $s['id'] ?>">
                            Editar
                        </a>

                        <a class="btn btn-danger"
                            href="../controller/ServicoController.php?acao=excluir&id=<?= $s['id'] ?>"
                            onclick="return confirm('Deseja excluir este serviço?')">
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