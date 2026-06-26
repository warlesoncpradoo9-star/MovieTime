<?php

require_once 'conexao.php';

class Servico
{
    private $conexao;

    public function __construct()
    {
        $db = new Conexao();
        $this->conexao = $db->conectar();
    }

    public function cadastrar(
        $nome,
        $descricao,
        $valor_estimado,
        $imagem
    )
    {
        $sql = "INSERT INTO servicos
                (nome, descricao, valor_estimado, imagem)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $descricao,
            $valor_estimado,
            $imagem
        ]);
    }

    public function listar()
    {
        $sql = "SELECT * FROM servicos ORDER BY id DESC";

        $stmt = $this->conexao->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM servicos WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar(
        $id,
        $nome,
        $descricao,
        $valor_estimado,
        $imagem
    )
    {
        $sql = "UPDATE servicos SET
                nome=?,
                descricao=?,
                valor_estimado=?,
                imagem=?
                WHERE id=?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $descricao,
            $valor_estimado,
            $imagem,
            $id
        ]);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM servicos WHERE id=?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([$id]);
    }
}