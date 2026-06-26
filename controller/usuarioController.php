<?php

require_once '../model/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = new Usuario();

    $resultado = $usuario->cadastrar(
        $nome,
        $email,
        $senha
    );

    if ($resultado) {

        echo "Usuário cadastrado com sucesso!";

    } else {

        echo "Erro ao cadastrar usuário!";
    }
}