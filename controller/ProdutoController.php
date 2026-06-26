<?php

require_once '../model/Produto.php';

$produto = new Produto();

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    case 'cadastrar':

$produto->cadastrar(
    $_POST['nome'],
    $_POST['descricao'],
    $_POST['categoria'],
    $_POST['preco'],
    $_POST['imagem']
);

        header('Location: ../view/listar_produtos.php');
        exit;

    case 'editar':

$produto->atualizar(
    $_POST['id'],
    $_POST['nome'],
    $_POST['descricao'],
    $_POST['categoria'],
    $_POST['preco'],
    $_POST['imagem']
);

        header('Location: ../view/listar_produtos.php');
        exit;

    case 'excluir':

        $produto->excluir($_GET['id']);

        header('Location: ../view/listar_produtos.php');
        exit;

    default:

        echo "Ação inválida!";
        break;
}