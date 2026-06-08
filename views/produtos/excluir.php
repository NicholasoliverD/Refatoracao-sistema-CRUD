<?php

$dao = new ProdutoDAO();

$id = $_GET['id'];

$produto =
$dao->buscarPorId($id);

if(!$produto){

    die('Produto não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $dao->excluir($id);

    header(
        'Location: ?pagina=produtos'
    );

    exit;
}

?>

<h1>Excluir Produto</h1>

<div class="card">

    <p>

        Deseja excluir o produto:

        <strong>

        <?= htmlspecialchars($produto['nome']) ?>

        </strong>

        ?

    </p>

</div>

<form method="POST">

    <button
    class="btn btn-danger"
    type="submit"
    >

    Confirmar Exclusão

    </button>

    <a
    href="?pagina=produtos"
    class="btn btn-primary"
    >

    Cancelar

    </a>

</form>