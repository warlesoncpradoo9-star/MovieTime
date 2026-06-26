<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/conexao.php';

$db = new Conexao();
$conexao = $db->conectar();

$totais = [];

$totais['clientes'] = $conexao
    ->query("SELECT COUNT(*) FROM clientes")
    ->fetchColumn();

$totais['produtos'] = $conexao
    ->query("SELECT COUNT(*) FROM produtos")
    ->fetchColumn();

$totais['servicos'] = $conexao
    ->query("SELECT COUNT(*) FROM servicos")
    ->fetchColumn();

$totais['mensagens'] = $conexao
    ->query("SELECT COUNT(*) FROM mensagens_contato")
    ->fetchColumn();

$totais['posts'] = $conexao
    ->query("SELECT COUNT(*) FROM posts_portfolio")
    ->fetchColumn();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - MovieTime</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="dashboard-wrapper">

        <div class="dashboard-header">

            <h1>🎬 MovieTime</h1>

            <p>
                Bem-vindo, <strong><?= $_SESSION['nome']; ?></strong>
            </p>

        </div>

        <div class="cards">

            <a href="listar_clientes.php" class="card">
                <h2>👥 Clientes</h2>
                <p><strong><?= $totais['clientes'] ?></strong></p>
                <p>Gerenciar clientes</p>
            </a>

            <a href="listar_produtos.php" class="card">
                <h2>🍿 Produtos</h2>
                <p><strong><?= $totais['produtos'] ?></strong></p>
                <p>Ingressos e combos</p>
            </a>

            <a href="listar_servicos.php" class="card">
                <h2>🎥 Serviços</h2>
                <p><strong><?= $totais['servicos'] ?></strong></p>
                <p>Gerenciar serviços</p>
            </a>

            <a href="listar_contatos.php" class="card">
                <h2>📩 Contato</h2>
                <p><strong><?= $totais['mensagens'] ?></strong></p>
                <p>Mensagens recebidas</p>
            </a>

            <a href="listar_posts.php" class="card">
                <h2>📰 Posts</h2>
                <p><strong><?= $totais['posts'] ?></strong></p>
                <p>Blog e Portfólio</p>
            </a>

        </div>

        <div class="logout-area">
            <a href="../controller/logout.php" class="logout-btn">
                Sair
            </a>
        </div>

    </div>

</body>

</html>