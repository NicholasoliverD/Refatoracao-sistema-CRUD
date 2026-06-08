<?php

$dao = new ProdutoDAO();

$id = $_GET['id'];

$produto =
$dao->buscarPorId($id);

if(!$produto){

    die('Produto não encontrado');

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $imagem =
    $produto['imagem'];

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

    $obj = new Produto(

        $_POST['nome'],
        $_POST['descricao'],
        $_POST['preco'],
        $_POST['estoque'],
        $imagem,
        $id

    );

    $dao->atualizar($obj);

    header(
        'Location: ?pagina=produtos'
    );

    exit;
}

?>

<h1>Editar Produto</h1>

<form
method="POST"
enctype="multipart/form-data"
>

    <label>Nome</label>

    <input
    type="text"
    name="nome"
    value="<?= htmlspecialchars($produto['nome']) ?>"
    required
    >

    <label>Descrição</label>

    <textarea
    name="descricao"
    ><?= htmlspecialchars($produto['descricao']) ?></textarea>

    <label>Preço</label>

    <input
    type="number"
    step="0.01"
    name="preco"
    value="<?= $produto['preco'] ?>"
    required
    >

    <label>Estoque</label>

    <input
    type="number"
    name="estoque"
    value="<?= $produto['estoque'] ?>"
    required
    >

    <?php if($produto['imagem']): ?>

        <img

        src="uploads/<?= $produto['imagem'] ?>"

        width="120"

        >

    <?php endif; ?>

    <label>Nova Imagem</label>

    <input
    type="file"
    name="imagem"
    >

    <button
    class="btn btn-primary"
    type="submit"
    >

    Atualizar

    </button>

</form>