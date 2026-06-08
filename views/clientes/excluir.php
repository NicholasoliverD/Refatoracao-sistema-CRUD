<?php

$dao = new ClienteDAO();

$id = $_GET['id'];

$cliente =
$dao->buscarPorId($id);

if(!$cliente){

    die('Cliente não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $dao->excluir($id);

    header(
        'Location: ?pagina=clientes'
    );

    exit;
}

?>

<h1>Excluir Cliente</h1>

<div class="card">

    <p>

        Deseja excluir o cliente:

        <strong>

        <?= htmlspecialchars($cliente['nome']) ?>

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
    href="?pagina=clientes"
    class="btn btn-primary"
    >

    Cancelar

    </a>

</form>