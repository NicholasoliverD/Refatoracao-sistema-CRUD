<?php

$dao = new ClienteDAO();

$id = $_GET['id'];

$cliente =
$dao->buscarPorId($id);

if(!$cliente){

    die('Cliente não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $obj = new Cliente(

        $_POST['nome'],
        $_POST['cpf'],
        $_POST['email'],
        $_POST['telefone'],
        $_POST['endereco'],
        $id

    );

    $dao->atualizar($obj);

    header(
        'Location: ?pagina=clientes'
    );

    exit;
}

?>

<h1>Editar Cliente</h1>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    value="<?= htmlspecialchars($cliente['nome']) ?>"
    required
    >

    <label>CPF</label>

    <input
    type="text"
    name="cpf"
    value="<?= htmlspecialchars($cliente['cpf']) ?>"
    required
    >

    <label>Email</label>

    <input
    type="email"
    name="email"
    value="<?= htmlspecialchars($cliente['email']) ?>"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    value="<?= htmlspecialchars($cliente['telefone']) ?>"
    >

    <label>Endereço</label>

    <input
    type="text"
    name="endereco"
    value="<?= htmlspecialchars($cliente['endereco']) ?>"
    >

    <button
    class="btn btn-primary"
    type="submit"
    >

    Atualizar

    </button>

</form>