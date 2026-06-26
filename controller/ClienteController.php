<?php

require_once '../model/Cliente.php';

$cliente = new Cliente();

$acao = $_GET['acao'] ?? '';

switch ($acao) {

case 'cadastro_home':

    $resultado = $cliente->cadastrar(
        $_POST['nome'],
        $_POST['email'],
        $_POST['telefone'],
        $_POST['cpf'],
        $_POST['data_nascimento'],
        $_POST['endereco'],
        $_POST['cidade'],
        $_POST['estado']
    );

    if ($resultado) {
        header('Location: ../index.php?cadastro=sucesso');
    } else {
        echo "Erro ao cadastrar cliente!";
    }

    break;

    case 'cadastrar':

        $resultado = $cliente->cadastrar(
            $_POST['nome'],
            $_POST['email'],
            $_POST['telefone'],
            $_POST['cpf'],
            $_POST['data_nascimento'],
            $_POST['endereco'],
            $_POST['cidade'],
            $_POST['estado']
        );

        if ($resultado) {
            header('Location: ../view/listar_clientes.php');
        } else {
            echo "Erro ao cadastrar cliente!";
        }

        break;

    case 'editar':

        $resultado = $cliente->atualizar(
            $_POST['id'],
            $_POST['nome'],
            $_POST['email'],
            $_POST['telefone'],
            $_POST['cpf'],
            $_POST['data_nascimento'],
            $_POST['endereco'],
            $_POST['cidade'],
            $_POST['estado']
        );

        if ($resultado) {
            header('Location: ../view/listar_clientes.php');
        } else {
            echo "Erro ao atualizar cliente!";
        }

        break;

    case 'excluir':

        $resultado = $cliente->excluir($_GET['id']);

        if ($resultado) {
            header('Location: ../view/listar_clientes.php');
        } else {
            echo "Erro ao excluir cliente!";
        }

        break;

    default:

        echo "Ação inválida!";
        break;
}