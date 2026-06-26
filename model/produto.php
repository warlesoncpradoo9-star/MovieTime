<?php

require_once 'conexao.php';

class Produto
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
    $categoria,
    $preco,
    $imagem
)
{
    $sql = "INSERT INTO produtos
            (nome, descricao, categoria, preco, imagem)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->conexao->prepare($sql);

    return $stmt->execute([
        $nome,
        $descricao,
        $categoria,
        $preco,
        $imagem
    ]);
}

    public function listar()
    {
        $sql = "SELECT * FROM produtos ORDER BY id DESC";

        $stmt = $this->conexao->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM produtos WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

public function atualizar(
    $id,
    $nome,
    $descricao,
    $categoria,
    $preco,
    $imagem
)
{
    $sql = "UPDATE produtos SET
            nome=?,
            descricao=?,
            categoria=?,
            preco=?,
            imagem=?
            WHERE id=?";

    $stmt = $this->conexao->prepare($sql);

    return $stmt->execute([
        $nome,
        $descricao,
        $categoria,
        $preco,
        $imagem,
        $id
    ]);
}

    public function excluir($id)
    {
        $sql = "DELETE FROM produtos WHERE id=?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([$id]);
    }
}