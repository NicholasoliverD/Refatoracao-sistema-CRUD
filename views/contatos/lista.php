<?php

$dao = new ContatoDAO();

$busca = $_GET['busca'] ?? '';

$paginaAtual = isset($_GET['p'])
    ? (int)$_GET['p']
    : 1;

$limite = 10;

$contatos = $dao->listar(
    $busca,
    $paginaAtual,
    $limite
);

$total = $dao->contar($busca);

$totalPaginas =
ceil($total / $limite);

?>

<div class="container">

    <h1>Contatos</h1>

    <a
    href="?pagina=cadastro_contato"
    class="btn btn-success"
    >

    Novo Contato

    </a>

    <br><br>

    <form method="GET">

        <input
        type="hidden"
        name="pagina"
        value="contatos"
        >

        <input
        type="text"
        name="busca"
        placeholder="Pesquisar..."
        value="<?= htmlspecialchars($busca) ?>"
        >

        <button
        type="submit"
        class="btn btn-primary"
        >

        Buscar

        </button>

    </form>

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Ações</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($contatos as $contato): ?>

            <tr>

                <td>
                    <?= $contato['id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($contato['nome']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($contato['email']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($contato['telefone']) ?>
                </td>

                <td>

                    <a
                    href="?pagina=editar_contato&id=<?= $contato['id'] ?>"
                    class="btn btn-warning"
                    >

                    Editar

                    </a>

                    <a
                    href="?pagina=excluir_contato&id=<?= $contato['id'] ?>"
                    class="btn btn-danger"
                    >

                    Excluir

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <div class="paginacao">

        <?php for(
            $i = 1;
            $i <= $totalPaginas;
            $i++
        ): ?>

            <a

            href="?pagina=contatos&busca=<?= urlencode($busca) ?>&p=<?= $i ?>"

            class="<?= $i == $paginaAtual ? 'ativo' : '' ?>"

            >

            <?= $i ?>

            </a>

        <?php endfor; ?>

    </div>

</div>