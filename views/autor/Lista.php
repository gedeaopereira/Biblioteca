<div class="row shadow m-4 p-2">
    <div class="col m-3">
        <button type="button" class="btn btn-success cadastrarAutorbnt" data-bs-toggle="modal" id="" data-bs-target="#dadosAutor">
            Cadastrar
        </button>
    </div>
</div>
<div class="modal fade" id="dadosAutor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="dadosAutorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dadosAutorLabel"></h5>
                <button type="button" class="btn-close fechar" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" class="form-control" id="DadosNome" placeholder="Nome" required>
                </div>
                <span id="Fail"></span>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" class="btn btn-success dadosAutor">Cadastrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="removerAutor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="removerAutor" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removerUsuarioLabel">Certeza que deseja remover o autor?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" data-bs-dismiss="modal" class="btn btn-danger removerAutorConfirmarBnt">Confirmar</button>
            </div>
        </div>
    </div>
</div>
<div class="row m-3">
    <?php $autores = $_COOKIE['autores']; ?>
    <h4><?php echo count($autores); ?> autor(s) listados</h4>
    <?php
    foreach ($autores as $autor) {
    ?>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $autor->nome; ?></h5>
                    <div class="row">
                        <div class="col-lg-12 mb-1">
                            <strong>Código: </strong>
                            <span class="cpfspan"><?php echo $autor->codigo; ?></span>
                        </div>
                    </div>
                    <a data-bs-toggle="modal" nome="<?php echo $autor->nome ?>" codigo="<?php echo $autor->codigo ?>" data-bs-target="#removerAutor" class="btn btn-danger removerAutorbnt">Remover</a>
                    <a data-bs-toggle="modal" data-bs-target="#dadosAutor" cpf="<?php echo $autor->codigo ?>" class="btn btn-primary editarAutorbnt">Editar</a>
                </div>
            </div>
        </div>
    <?php
    } ?>

</div>



<script type="text/javascript" src="/Biblioteca/views/assets/js/autorCadastro.js"></script>