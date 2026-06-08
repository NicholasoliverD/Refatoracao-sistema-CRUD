<?php

$dao = new ContatoDAO();

$id = $_GET['id'];

$contato =
$dao->buscarPorId($id);

if(!$contato){

    die('Contato não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $dao->excluir($id);

    header(
        'Location: ?pagina=contatos'
    );

    exit;
}

?>

<h1>Excluir Contato</h1>

<div class="card">

    <p>

        Deseja excluir:

        <strong>

        <?= htmlspecialchars($contato['nome']) ?>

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
    href="?pagina=contatos"
    class="btn btn-primary"
    >

    Cancelar

    </a>

</form>