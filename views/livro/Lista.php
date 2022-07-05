<?php $autor = $_COOKIE['autor'];
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
$login = $_SESSION['login'];
?>
<?php if (is_a($login, "Funcionario")) { ?>
    <div class="row shadow m-4 p-2">
        <div class="col m-3">
            <button type="button" class="btn btn-success cadastrarLivrobnt" data-bs-toggle="modal" id="" data-bs-target="#dadosLivro">
                Cadastrar
            </button>
        </div>
    </div>
    <div class="modal fade" id="dadosLivro" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="dadosLivroLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dadosLivroLabel"></h5>
                    <button type="button" class="btn-close fechar" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="titulo">Titulo</label>
                        <input type="text" class="form-control" id="Dadostitulo" placeholder="Titulo" required>
                    </div>
                    <div class="form-group">
                        <label for="editora">Editora</label>
                        <input type="text" class="form-control" id="Dadoseditora" placeholder="Editora" required>
                    </div>
                    <div class="form-group">
                        <label for="ano">Ano</label>
                        <input type="text" minlength="4" class="form-control" id="Dadosano" placeholder="Ano" required ano>
                    </div>
                    <div class="form-group">
                        <label for="edicao">Edição</label>
                        <input type="text" class="form-control" id="Dadosedicao" placeholder="Edição">
                    </div>
                    <div class="form-group">
                        <label for="genero">Gênero</label>
                        <input type="text" class="form-control" id="Dadosgenero" placeholder="Gênero" required>
                    </div>
                    <div class="form-group">
                        <label for="autor">Autor</label>
                        <select type="autor" class="form-control" id="Dadosautor" required>
                            <option value=""></option>
                            <?php foreach ($autor as $a) { ?>
                                <option value="<?php echo $a['a_codigo']; ?>"><?php echo $a['a_nome']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <span id="Fail"></span>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
                    <button id="" type="button" class="btn btn-success dadosLivro"></button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="removerLivro" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="removerLivroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="removerLivroLabel">Certeza que deseja remover o livro "<span class="tituloLivro"></span>"?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancelar</button>
                    <button id="" type="button" data-bs-dismiss="modal" class="btn btn-danger removerLivroComfirmarBnt">Confirmar</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<div class="row m-3">
    <?php $livros = $_COOKIE['livros']; ?>
    <h4><?php echo count($livros); ?> Livro(s) listados</h4>
    <?php
    foreach ($livros as $livro) {
    ?>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $livro->titulo; ?></h5>
                    <div class="row">
                        <div class="col-lg-12 mb-1">
                            <strong>Editora: </strong>
                            <span><?php echo $livro->editora; ?></span>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <strong>Ano: </strong>
                            <span><?php echo $livro->ano; ?></span>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <strong>Edição: </strong>
                            <span><?php echo $livro->edicao; ?></span>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <strong>Gênero: </strong>
                            <span><?php echo $livro->genero; ?></span>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <strong>Autor: </strong>
                            <span><?php echo $livro->autor; ?></span>
                        </div>
                    </div>
                    <?php if (is_a($login, "Funcionario")) { ?>
                        <a data-bs-toggle="modal" titulo="<?php echo $livro->titulo ?>" codigo="<?php echo $livro->codigo ?>" data-bs-target="#removerLivro" class="btn btn-danger removerLivrobnt">Remover</a>
                        <a data-bs-toggle="modal" data-bs-target="#dadosLivro" codigo="<?php echo $livro->codigo ?>" class="btn btn-primary editarLivrobnt">Editar</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php
    } ?>
</div>

<script type="text/javascript" src="/Biblioteca/views/assets/js/livroCadastro.js"></script>