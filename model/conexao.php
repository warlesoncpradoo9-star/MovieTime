<?php

class Conexao
{
    private $host = "172.16.18.222";
    private $dbname = "warlesont1";
    private $user = "warleson";
    private $pass = "warleson";

    public function conectar()
    {
        try {

            $conexao = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );

            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexao;

        } catch (PDOException $e) {

            die("Erro na conexão: " . $e->getMessage());
        }
    }
}