<?php

$dao = new ClienteDAO();

$busca = $_GET['busca'] ?? '';

$paginaAtual = isset($_GET['p'])
    ? (int)$_GET['p']
    : 1;

$limite = 10;

$clientes = $dao->listar(
    $busca,
    $paginaAtual,
    $limite
);

$total = $dao->contar($busca);

$totalPaginas =
ceil($total / $limite);

?>

<div class="container">

    <h1>Clientes</h1>

    <div class="acoes-topo">

        <a
        href="?pagina=cadastro_cliente"
        class="btn btn-success"
        >

        Novo Cliente

        </a>

    </div>

    <form method="GET">

        <input
        type="hidden"
        name="pagina"
        value="clientes"
        >

        <input
        type="text"
        name="busca"
        placeholder="Pesquisar cliente..."
        value="<?= htmlspecialchars($busca) ?>"
        >

        <button
        class="btn btn-primary"
        type="submit"
        >

        Buscar

        </button>

    </form>

    <table>

        <thead>

        <tr>

            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>

        </tr>

        </thead>

        <tbody>

        <?php foreach($clientes as $cliente): ?>

            <tr>

                <td>
                    <?= $cliente['id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($cliente['nome']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($cliente['cpf']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($cliente['email']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($cliente['telefone']) ?>
                </td>

                <td>

                    <a
                    class="btn btn-warning"
                    href="?pagina=editar_cliente&id=<?= $cliente['id'] ?>"
                    >

                    Editar

                    </a>

                    <a
                    class="btn btn-danger"
                    href="?pagina=excluir_cliente&id=<?= $cliente['id'] ?>"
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
            href="?pagina=clientes&busca=<?= urlencode($busca) ?>&p=<?= $i ?>"
            class="<?= $i == $paginaAtual ? 'ativo' : '' ?>"
            >

            <?= $i ?>

            </a>

        <?php endfor; ?>

    </div>

</div>