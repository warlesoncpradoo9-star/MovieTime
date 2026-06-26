<?php

session_start();

require_once '../model/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = new Usuario();

    $dadosUsuario = $usuario->buscarPorEmail($email);

    if ($dadosUsuario && password_verify($senha, $dadosUsuario['senha'])) {

        $_SESSION['id'] = $dadosUsuario['id'];
        $_SESSION['nome'] = $dadosUsuario['nome'];
        $_SESSION['email'] = $dadosUsuario['email'];
        $_SESSION['nivel_acesso'] = $dadosUsuario['nivel_acesso'];

        header('Location: ../view/dashboard.php');
        exit;

    } else {

        echo "Email ou senha inválidos!";
    }
}