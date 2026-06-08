<?php

$dao = new ProdutoDAO();

$busca = $_GET['busca'] ?? '';

$paginaAtual = isset($_GET['p'])
    ? (int)$_GET['p']
    : 1;

$limite = 10;

$produtos = $dao->listar(
    $busca,
    $paginaAtual,
    $limite
);

$total = $dao->contar($busca);

$totalPaginas =
ceil($total / $limite);

$valorEstoque =
$dao->valorTotalEstoque();

?>

<div class="container">

    <h1>Produtos</h1>

    <a
    href="?pagina=cadastro_produto"
    class="btn btn-success"
    >

    Novo Produto

    </a>

    <br><br>

    <form method="GET">

        <input
        type="hidden"
        name="pagina"
        value="produtos"
        >

        <input
        type="text"
        name="busca"
        placeholder="Pesquisar produto..."
        value="<?= htmlspecialchars($busca) ?>"
        >

        <button
        type="submit"
        class="btn btn-primary"
        >

        Buscar

        </button>

    </form>

    <div class="card-info">

        <strong>

        Valor Total em Estoque:

        R$ <?= number_format(
            $valorEstoque,
            2,
            ',',
            '.'
        ) ?>

        </strong>

    </div>

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Imagem</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($produtos as $produto): ?>

            <tr>

                <td><?= $produto['id'] ?></td>

                <td>

                    <?php if(!empty($produto['imagem'])): ?>

                        <img

                        src="uploads/<?= $produto['imagem'] ?>"

                        width="80"

                        >

                    <?php endif; ?>

                </td>

                <td>

                    <?= htmlspecialchars($produto['nome']) ?>

                </td>

                <td>

                    R$
                    <?= number_format(
                        $produto['preco'],
                        2,
                        ',',
                        '.'
                    ) ?>

                </td>

                <td>

                    <?= $produto['estoque'] ?>

                </td>

                <td>

                    <a

                    href="?pagina=editar_produto&id=<?= $produto['id'] ?>"

                    class="btn btn-warning"

                    >

                    Editar

                    </a>

                    <a

                    href="?pagina=excluir_produto&id=<?= $produto['id'] ?>"

                    class="btn btn-danger"

                    >

                    Excluir

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>