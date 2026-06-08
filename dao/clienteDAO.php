<?php

require_once 'config/Conexao.php';
require_once 'entities/Cliente.php';

class ClienteDAO {

    private $conn;

    public function __construct() {

        $this->conn = Conexao::getConexao();
    }

    public function cadastrar(Cliente $cliente) {

        $sql = "

            INSERT INTO clientes
            (
                nome,
                cpf,
                email,
                telefone,
                endereco
            )

            VALUES
            (
                ?,?,?,?,?
            )

        ";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([

            $cliente->getNome(),
            $cliente->getCpf(),
            $cliente->getEmail(),
            $cliente->getTelefone(),
            $cliente->getEndereco()

        ]);
    }

    public function listar(
        $busca = '',
        $pagina = 1,
        $limite = 10
    ) {

        $offset =
        ($pagina - 1) * $limite;

        $sql = "

            SELECT *
            FROM clientes
            WHERE nome LIKE ?
            ORDER BY id ASC
            LIMIT $limite
            OFFSET $offset

        ";

        $stmt =
        $this->conn->prepare($sql);

        $stmt->execute([

            "%$busca%"

        ]);

        return $stmt->fetchAll();
    }

    public function contar(
        $busca = ''
    ) {

        $sql = "

            SELECT COUNT(*)
            FROM clientes
            WHERE nome LIKE ?

        ";

        $stmt =
        $this->conn->prepare($sql);

        $stmt->execute([

            "%$busca%"

        ]);

        return $stmt->fetchColumn();
    }

    public function buscarPorId(
        $id
    ) {

        $stmt =
        $this->conn->prepare(

            "SELECT * FROM clientes
             WHERE id = ?"

        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function atualizar(
        Cliente $cliente
    ) {

        $sql = "

            UPDATE clientes

            SET

            nome = ?,
            cpf = ?,
            email = ?,
            telefone = ?,
            endereco = ?

            WHERE id = ?

        ";

        $stmt =
        $this->conn->prepare($sql);

        return $stmt->execute([

            $cliente->getNome(),
            $cliente->getCpf(),
            $cliente->getEmail(),
            $cliente->getTelefone(),
            $cliente->getEndereco(),
            $cliente->getId()

        ]);
    }

    public function excluir(
        $id
    ) {

        $stmt =
        $this->conn->prepare(

            "DELETE FROM clientes
             WHERE id = ?"

        );

        return $stmt->execute([$id]);
    }
}