<?php

require_once '../model/Contato.php';

$contato = new Contato();

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    case 'cadastrar':

        $contato->cadastrar(
            $_POST['nome'],
            $_POST['email'],
            $_POST['telefone'],
            $_POST['assunto'],
            $_POST['mensagem'],
            $_POST['forma_preferida_contato']
        );

        header('Location: ../view/mensagem_enviada.php');
        exit;

    case 'excluir':

        $contato->excluir($_GET['id']);

        header('Location: ../view/listar_contatos.php');
        exit;

    default:

        echo "Ação inválida!";
        break;
}