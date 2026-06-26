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
    <title>Cadastrar Post</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>Cadastrar Post</h2>

        <form action="../controller/PostController.php?acao=cadastrar" method="POST">

            <input
                type="text"
                name="titulo"
                placeholder="Título do post"
                required>

            <br><br>

            <textarea
                name="conteudo"
                placeholder="Conteúdo do post"
                rows="8"
                required></textarea>

            <br><br>

            <input
                type="text"
                name="imagem"
                placeholder="URL da imagem">

            <br><br>

            <button type="submit">
                Cadastrar
            </button>

        </form>

        <br>

        <a href="listar_posts.php">
            Voltar
        </a>

    </div>

</body>

</html>