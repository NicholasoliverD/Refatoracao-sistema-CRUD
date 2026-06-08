<?php

require_once 'config/Conexao.php';
require_once 'entities/Produto.php';

class ProdutoDAO {

    private $conn;

    public function __construct() {

        $this->conn =
        Conexao::getConexao();
    }

    public function cadastrar(
        Produto $produto
    ) {

        $sql = "

            INSERT INTO produtos

            (
                nome,
                descricao,
                preco,
                estoque,
                imagem
            )

            VALUES

            (
                ?,?,?,?,?
            )

        ";

        $stmt =
        $this->conn->prepare($sql);

        return $stmt->execute([

            $produto->getNome(),
            $produto->getDescricao(),
            $produto->getPreco(),
            $produto->getEstoque(),
            $produto->getImagem()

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
            FROM produtos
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
             FROM produtos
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

            "SELECT * FROM produtos
             WHERE id = ?"

        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function atualizar(
        Produto $produto
    ) {

        $sql = "

            UPDATE produtos

            SET

            nome = ?,
            descricao = ?,
            preco = ?,
            estoque = ?,
            imagem = ?

            WHERE id = ?

        ";

        $stmt =
        $this->conn->prepare($sql);

        return $stmt->execute([

            $produto->getNome(),
            $produto->getDescricao(),
            $produto->getPreco(),
            $produto->getEstoque(),
            $produto->getImagem(),
            $produto->getId()

        ]);
    }

    public function excluir(
        $id
    ) {

        $stmt =
        $this->conn->prepare(

            "DELETE FROM produtos
             WHERE id = ?"

        );

        return $stmt->execute([$id]);
    }

    public function valorTotalEstoque() {

        $sql = "

            SELECT
            SUM(preco * estoque)
            AS total

            FROM produtos

        ";

        return $this->conn
                    ->query($sql)
                    ->fetch()['total'];
    }
}