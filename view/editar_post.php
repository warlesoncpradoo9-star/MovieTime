<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Post.php';

$postModel = new Post();

$post = $postModel->buscarPorId($_GET['id']);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Post</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>📰 Editar Post</h2>

        <form action="../controller/PostController.php?acao=editar" method="POST">

            <input type="hidden" name="id" value="<?= $post['id'] ?>">

            <input type="text" name="titulo" value="<?= $post['titulo'] ?>" required>

            <textarea name="conteudo" rows="8" required><?= $post['conteudo'] ?></textarea>

            <input type="text" name="imagem" value="<?= $post['imagem'] ?>" placeholder="URL da imagem">

            <button type="submit" class="btn btn-primary">
                Atualizar Post
            </button>

        </form>

        <br>

        <a href="listar_posts.php" class="btn btn-primary">
            Voltar
        </a>

    </div>

</body>

</html>