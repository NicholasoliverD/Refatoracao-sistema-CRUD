<?php

require_once 'config/Conexao.php';
require_once 'entities/Contato.php';

class ContatoDAO {

    private $conn;

    public function __construct() {

        $this->conn =
        Conexao::getConexao();
    }

    public function cadastrar(
        Contato $contato
    ) {

        $sql = "

            INSERT INTO contatos
            (
                nome,
                email,
                telefone
            )

            VALUES
            (
                ?,?,?
            )

        ";

        $stmt =
        $this->conn->prepare($sql);

        return $stmt->execute([

            $contato->getNome(),
            $contato->getEmail(),
            $contato->getTelefone()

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
            FROM contatos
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

        $stmt =
        $this->conn->prepare(

            "SELECT COUNT(*)
             FROM contatos
             WHERE nome LIKE ?"

        );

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

            "SELECT * FROM contatos
             WHERE id = ?"

        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function atualizar(
        Contato $contato
    ) {

        $sql = "

            UPDATE contatos

            SET

            nome = ?,
            email = ?,
            telefone = ?

            WHERE id = ?

        ";

        $stmt =
        $this->conn->prepare($sql);

        return $stmt->execute([

            $contato->getNome(),
            $contato->getEmail(),
            $contato->getTelefone(),
            $contato->getId()

        ]);
    }

    public function excluir(
        $id
    ) {

        $stmt =
        $this->conn->prepare(

            "DELETE FROM contatos
             WHERE id = ?"

        );

        return $stmt->execute([$id]);
    }
}