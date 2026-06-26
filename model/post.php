<?php

require_once 'conexao.php';

class Post
{
    private $conexao;

    public function __construct()
    {
        $db = new Conexao();
        $this->conexao = $db->conectar();
    }

    public function cadastrar(
        $titulo,
        $conteudo,
        $imagem
    )
    {
        $sql = "INSERT INTO posts_portfolio
                (
                    titulo,
                    conteudo,
                    imagem
                )
                VALUES (?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $titulo,
            $conteudo,
            $imagem
        ]);
    }

    public function listar()
    {
        $sql = "SELECT * FROM posts_portfolio
                ORDER BY id DESC";

        $stmt = $this->conexao->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM posts_portfolio
                WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar(
        $id,
        $titulo,
        $conteudo,
        $imagem
    )
    {
        $sql = "UPDATE posts_portfolio SET
                titulo = ?,
                conteudo = ?,
                imagem = ?
                WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $titulo,
            $conteudo,
            $imagem,
            $id
        ]);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM posts_portfolio
                WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([$id]);
    }
}