<?php

require_once '../model/Servico.php';

$servico = new Servico();

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    case 'cadastrar':

        $servico->cadastrar(
            $_POST['nome'],
            $_POST['descricao'],
            $_POST['valor_estimado'],
            $_POST['imagem']
        );

        header('Location: ../view/listar_servicos.php');
        exit;

    case 'editar':

        $servico->atualizar(
            $_POST['id'],
            $_POST['nome'],
            $_POST['descricao'],
            $_POST['valor_estimado'],
            $_POST['imagem']
        );

        header('Location: ../view/listar_servicos.php');
        exit;

    case 'excluir':

        $servico->excluir($_GET['id']);

        header('Location: ../view/listar_servicos.php');
        exit;

    default:

        echo "Ação inválida!";
        break;
}