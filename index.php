<?php

require_once __DIR__ . '/config/Conexao.php';

require_once __DIR__ . '/entities/Cliente.php';
require_once __DIR__ . '/entities/Contato.php';
require_once __DIR__ . '/entities/Produto.php';

require_once __DIR__ . '/dao/ClienteDAO.php';
require_once __DIR__ . '/dao/ContatoDAO.php';
require_once __DIR__ . '/dao/ProdutoDAO.php';

$pagina = $_GET['pagina'] ?? 'dashboard';

include __DIR__ . '/views/cabecalho.php';

switch($pagina){

    // CLIENTES
    case 'clientes':
        include __DIR__ . '/views/clientes/lista.php';
    break;

    case 'cadastro_cliente':
        include __DIR__ . '/views/clientes/cadastro.php';
    break;

    case 'editar_cliente':
        include __DIR__ . '/views/clientes/editar.php';
    break;

    case 'excluir_cliente':
        include __DIR__ . '/views/clientes/excluir.php';
    break;

    // CONTATOS
    case 'contatos':
        include __DIR__ . '/views/contatos/lista.php';
    break;

    case 'cadastro_contato':
        include __DIR__ . '/views/contatos/cadastro.php';
    break;

    case 'editar_contato':
        include __DIR__ . '/views/contatos/editar.php';
    break;

    case 'excluir_contato':
        include __DIR__ . '/views/contatos/excluir.php';
    break;

    // PRODUTOS
    case 'produtos':
        include __DIR__ . '/views/produtos/lista.php';
    break;

    case 'cadastro_produto':
        include __DIR__ . '/views/produtos/cadastro.php';
    break;

    case 'editar_produto':
        include __DIR__ . '/views/produtos/editar.php';
    break;

    case 'excluir_produto':
        include __DIR__ . '/views/produtos/excluir.php';
    break;

    // DASHBOARD
    default:

        $clienteDAO = new ClienteDAO();
        $contatoDAO = new ContatoDAO();
        $produtoDAO = new ProdutoDAO();

        $totalClientes = $clienteDAO->contar();
        $totalContatos = $contatoDAO->contar();
        $totalProdutos = $produtoDAO->contar();

        $valorEstoque = $produtoDAO->valorTotalEstoque();

        ?>

        <div class="cards">

            <div class="card">
                <h2>Clientes</h2>
                <p><?= $totalClientes ?></p>
            </div>

            <div class="card">
                <h2>Contatos</h2>
                <p><?= $totalContatos ?></p>
            </div>

            <div class="card">
                <h2>Produtos</h2>
                <p><?= $totalProdutos ?></p>
            </div>

            <div class="card">
                <h2>Estoque</h2>
                <p>
                    R$
                    <?= number_format(
                        $valorEstoque,
                        2,
                        ',',
                        '.'
                    ) ?>
                </p>
            </div>

        </div>

        <?php

    break;
}

include __DIR__ . '/views/rodape.php';