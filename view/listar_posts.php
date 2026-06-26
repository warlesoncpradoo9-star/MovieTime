<?php

session_start();

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require_once '../model/Post.php';

$post = new Post();
$posts = $post->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Posts Cadastrados</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="crud-container">

        <h2>📰 Posts Cadastrados</h2>

        <a href="dashboard.php" class="btn btn-primary">
            Dashboard
        </a>

        <a href="cadastrar_post.php" class="btn btn-primary">
            Novo Post
        </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Conteúdo</th>
                <th>Imagem</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($posts as $p): ?>

            <tr>

                <td><?= $p['id'] ?></td>

                <td><?= $p['titulo'] ?></td>

                <td><?= substr($p['conteudo'], 0, 80) ?>...</td>

                <td><?= $p['imagem'] ?></td>

                <td>

                    <div class="acoes">

                        <a class="btn btn-warning" href="editar_post.php?id=<?= $p['id'] ?>">
                            Editar
                        </a>

                        <a class="btn btn-danger"
                            href="../controller/PostController.php?acao=excluir&id=<?= $p['id'] ?>"
                            onclick="return confirm('Deseja realmente excluir este post?')">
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