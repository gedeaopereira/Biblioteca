<?php $ano = $_COOKIE['ano'];
$editora = $_COOKIE['editora'];
$genero = $_COOKIE['genero'];
$autor = $_COOKIE['autor'];
?>

<div class="row shadow mt-4 p-4">
    <div class="col-md-3 shadow-lg p-4">
        <form id="buscarLivros">
            <div class="form-group mb-3">
                <label for="titulo">Titulo: </label>
                <input type="titulo" class="form-control" id="titulo" placeholder="Titulo">
            </div>

            <div class="form-group mb-3">
                <label for="ano">Ano: </label>
                <select type="Ano" class="form-control" id="ano">
                    <option value=""></option>
                    <?php foreach ($ano as $a) { ?>
                        <option value="<?php echo $a['ano']; ?>"><?php echo $a['ano']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group mb-3">
                <label for="editora">Editora: </label>
                <select type="editora" class="form-control" id="editora">
                    <option value=""></option>
                    <?php foreach ($editora as $e) { ?>
                        <option value="<?php echo $e['editora']; ?>"><?php echo $e['editora']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="genero">Genero: </label>
                <select type="genero" class="form-control" id="genero">
                    <option value=""></option>
                    <?php foreach ($genero as $g) { ?>

                        <option value="<?php echo $g['genero']; ?>"><?php echo $g['genero']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="autor">Autor: </label>
                <select type="autor" class="form-control" id="autor">
                    <option value=""></option>
                    <?php foreach ($autor as $a) { ?>
                        <option value="<?php echo $a['a_nome']; ?>"><?php echo $a['a_nome']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" id="Buscar" class="btn btn-success mt-3">Buscar</button>



        </form>
    </div>

    <div class="col-md-9">
        <div class="px-5 py-3">
        </div>
        <div class="listaLivro">
        </div>
    </div>

    <script type="text/javascript" src="/Biblioteca/views/assets/js/livro.js"></script>