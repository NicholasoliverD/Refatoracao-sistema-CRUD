<?php

$dao = new ContatoDAO();

$id = $_GET['id'];

$contato =
$dao->buscarPorId($id);

if(!$contato){

    die('Contato não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $obj = new Contato(

        $_POST['nome'],
        $_POST['email'],
        $_POST['telefone'],
        $id

    );

    $dao->atualizar($obj);

    header(
        'Location: ?pagina=contatos'
    );

    exit;
}

?>

<h1>Editar Contato</h1>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    value="<?= htmlspecialchars($contato['nome']) ?>"
    required
    >

    <label>Email</label>

    <input
    type="email"
    name="email"
    value="<?= htmlspecialchars($contato['email']) ?>"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    value="<?= htmlspecialchars($contato['telefone']) ?>"
    >

    <button
    class="btn btn-primary"
    type="submit"
    >

    Atualizar

    </button>

</form>