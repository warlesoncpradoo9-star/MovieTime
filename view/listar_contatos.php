<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Contato.php';

$contato = new Contato();
$contatos = $contato->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Mensagens Recebidas</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>📩 Mensagens Recebidas</h2>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Assunto</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($contatos as $c): ?>

            <tr>

                <td><?= $c['id'] ?></td>

                <td><?= $c['nome'] ?></td>

                <td><?= $c['email'] ?></td>

                <td><?= $c['assunto'] ?></td>

                <td><?= date('d/m/Y', strtotime($c['criado_em'])) ?></td>

                <td>

                    <div class="acoes">

                        <a class="btn btn-warning" href="visualizar_contato.php?id=<?= $c['id'] ?>">
                            Visualizar
                        </a>

                        <a class="btn btn-danger"
                            href="../controller/ContatoController.php?acao=excluir&id=<?= $c['id'] ?>"
                            onclick="return confirm('Deseja excluir esta mensagem?')">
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