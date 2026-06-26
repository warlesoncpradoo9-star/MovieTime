<?php

require_once 'conexao.php';

class Contato
{
    private $conexao;

    public function __construct()
    {
        $db = new Conexao();
        $this->conexao = $db->conectar();
    }

    public function cadastrar(
        $nome,
        $email,
        $telefone,
        $assunto,
        $mensagem,
        $forma_preferida_contato
    )
    {
        $sql = "INSERT INTO mensagens_contato
                (
                    nome,
                    email,
                    telefone,
                    assunto,
                    mensagem,
                    forma_preferida_contato
                )
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $email,
            $telefone,
            $assunto,
            $mensagem,
            $forma_preferida_contato
        ]);
    }

    public function listar()
    {
        $sql = "SELECT * FROM mensagens_contato ORDER BY id DESC";

        $stmt = $this->conexao->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM mensagens_contato WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM mensagens_contato WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([$id]);
    }
}