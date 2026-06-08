<?php

$erro = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    try{

        $cliente = new Cliente(

            $_POST['nome'],
            $_POST['cpf'],
            $_POST['email'],
            $_POST['telefone'],
            $_POST['endereco']

        );

        $dao = new ClienteDAO();

        $dao->cadastrar($cliente);

        header(
            'Location: ?pagina=clientes'
        );

        exit;

    }catch(Exception $e){

        $erro = $e->getMessage();

    }
}

?>

<h1>Cadastrar Cliente</h1>

<?php if($erro): ?>

<div class="erro">

    <?= $erro ?>

</div>

<?php endif; ?>

<form method="POST">

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    required
    >

    <label>CPF</label>

    <input
    type="text"
    name="cpf"
    required
    >

    <label>Email</label>

    <input
    type="email"
    name="email"
    required
    >

    <label>Telefone</label>

    <input
    type="text"
    name="telefone"
    >

    <label>Endereço</label>

    <input
    type="text"
    name="endereco"
    >

    <button
    type="submit"
    class="btn btn-success"
    >

    Salvar

    </button>

</form>