<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Contato.php';

$contatoModel = new Contato();

$contato = $contatoModel->buscarPorId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Visualizar Mensagem</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>📩 Visualizar Mensagem</h2>

        <p><strong>Nome:</strong> <?= $contato['nome'] ?></p>

        <br>

        <p><strong>Email:</strong> <?= $contato['email'] ?></p>

        <br>

        <p><strong>Telefone:</strong> <?= $contato['telefone'] ?></p>

        <br>

        <p><strong>Assunto:</strong> <?= $contato['assunto'] ?></p>

        <br>

        <p><strong>Forma de Contato:</strong> <?= $contato['forma_preferida_contato'] ?></p>

        <br>

        <p><strong>Mensagem:</strong></p>

        <p><?= nl2br($contato['mensagem']) ?></p>

        <br><br>

        <a href="listar_contatos.php" class="btn btn-primary">
            Voltar
        </a>

    </div>

</body>

</html>