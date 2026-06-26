<?php

require_once 'conexao.php';

class Cliente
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
        $cpf,
        $data_nascimento,
        $endereco,
        $cidade,
        $estado
    )
    {
        $sql = "INSERT INTO clientes
        (
            nome,
            email,
            telefone,
            cpf,
            data_nascimento,
            endereco,
            cidade,
            estado
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $email,
            $telefone,
            $cpf,
            $data_nascimento,
            $endereco,
            $cidade,
            $estado
        ]);
    }

    public function listar()
    {
        $sql = "SELECT * FROM clientes ORDER BY id DESC";

        $stmt = $this->conexao->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM clientes WHERE id = ?";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizar(
        $id,
        $nome,
        $email,
        $telefone,
        $cpf,
        $data_nascimento,
        $endereco,
        $cidade,
        $estado
    )
    {
        $sql = "UPDATE clientes SET
                nome=?,
                email=?,
                telefone=?,
                cpf=?,
                data_nascimento=?,
                endereco=?,
                cidade=?,
                estado=?
                WHERE id=?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            $nome,
            $email,
            $telefone,
            $cpf,
            $data_nascimento,
            $endereco,
            $cidade,
            $estado,
            $id
        ]);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM clientes WHERE id=?";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([$id]);
    }
}