<?php

require_once 'conexao.php';

class Usuario
{
    private $conexao;

    public function __construct()
    {
        $db = new Conexao();
        $this->conexao = $db->conectar();
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $email, $senha)
    {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                (nome, email, senha, nivel_acesso)
                VALUES (?, ?, ?, 'admin')";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $email,
            $senhaHash
        ]);
    }
}