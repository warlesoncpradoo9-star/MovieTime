<?php

require_once 'usuario.php';

$usuario = new Usuario();

$usuario->cadastrar(
    'Warleson',
    'admin@movietime.com',
    '123'
);

echo "Admin criado com sucesso!";