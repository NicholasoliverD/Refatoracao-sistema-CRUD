<?php

$erro = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    try{

        $contato = new Contato(

            $_POST['nome'],
            $_POST['email'],
            $_POST['telefone']

        );

        $dao = new ContatoDAO();

        $dao->cadastrar($contato);

        header(
            'Location: ?pagina=contatos'
        );

        exit;

    }catch(Exception $e){

        $erro = $e->getMessage();

    }
}

?>

<h1>Novo Contato</h1>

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

    <button
    type="submit"
    class="btn btn-success"
    >

    Salvar

    </button>

</form>