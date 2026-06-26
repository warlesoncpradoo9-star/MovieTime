<?php

require_once '../model/Post.php';

$post = new Post();

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    case 'cadastrar':

        $resultado = $post->cadastrar(
            $_POST['titulo'],
            $_POST['conteudo'],
            $_POST['imagem']
        );

        if ($resultado) {
            header('Location: ../view/listar_posts.php');
        } else {
            echo "Erro ao cadastrar post!";
        }

        break;

    case 'editar':

        $resultado = $post->atualizar(
            $_POST['id'],
            $_POST['titulo'],
            $_POST['conteudo'],
            $_POST['imagem']
        );

        if ($resultado) {
            header('Location: ../view/listar_posts.php');
        } else {
            echo "Erro ao atualizar post!";
        }

        break;

    case 'excluir':

        $resultado = $post->excluir($_GET['id']);

        if ($resultado) {
            header('Location: ../view/listar_posts.php');
        } else {
            echo "Erro ao excluir post!";
        }

        break;

    default:

        echo "Ação inválida!";
        break;
}