<?php

$erro = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    try{

        $imagem = '';

        if(
            isset($_FILES['imagem']) &&
            $_FILES['imagem']['error'] === 0
        ){

            $imagem =
            time() .
            '_' .
            $_FILES['imagem']['name'];

            move_uploaded_file(

                $_FILES['imagem']['tmp_name'],

                'uploads/' . $imagem

            );
        }

        $produto = new Produto(

            $_POST['nome'],
            $_POST['descricao'],
            $_POST['preco'],
            $_POST['estoque'],
            $imagem

        );

        $dao = new ProdutoDAO();

        $dao->cadastrar($produto);

        header(
            'Location: ?pagina=produtos'
        );

        exit;

    }catch(Exception $e){

        $erro =
        $e->getMessage();

    }
}

?>

<h1>Cadastrar Produto</h1>

<form
method="POST"
enctype="multipart/form-data"
>

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    required
    >

    <label>Descrição</label>

    <textarea
    name="descricao"
    ></textarea>

    <label>Preço</label>

    <input
    type="number"
    step="0.01"
    name="preco"
    required
    >

    <label>Estoque</label>

    <input
    type="number"
    name="estoque"
    required
    >

    <label>Imagem</label>

    <input
    type="file"
    name="imagem"
    accept="image/*"
    >

    <button
    class="btn btn-success"
    type="submit"
    >

    Salvar

    </button>

</form>