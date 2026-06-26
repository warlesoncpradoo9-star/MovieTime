<?php

session_start();

require_once '../model/Produto.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    case 'adicionar':

        $id = $_GET['id'];

        $produtoModel = new Produto();
        $produto = $produtoModel->buscarPorId($id);

        if ($produto) {
            $_SESSION['carrinho'][] = $produto;
        }

        header('Location: ../index.php#produtos');
        exit;

    case 'remover':

        $indice = $_GET['indice'];

        if (isset($_SESSION['carrinho'][$indice])) {
            unset($_SESSION['carrinho'][$indice]);
            $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
        }

        header('Location: ../view/meu_carrinho.php');
        exit;
}