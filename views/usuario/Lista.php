<div class="row shadow m-4 p-2">
    <div class="col m-3">
        <button type="button" class="btn btn-success cadastrarUsuariobnt" data-bs-toggle="modal" id="" data-bs-target="#dadosUsuario">
            Cadastrar
        </button>
    </div>
</div>
<div class="modal fade" id="dadosUsuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="dadosUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dadosUsuarioLabel"></h5>
                <button type="button" class="btn-close fechar" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input type="text" class="form-control" id="DadosCpf" placeholder="CPF" required data-mask-for-cpf>
                </div>  
                <div class="form-group">
                    <label for="editora">Nome</label>
                    <input type="text" class="form-control" id="DadosNome" placeholder="Nome" required>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" class="form-control" id="DadosSenha" placeholder="Senha" required>
                </div>
                <div class="form-group">
                    <label for="endereco">Endereço</label>
                    <input type="text" class="form-control" id="DadosEndereco" placeholder="Endereço" required>
                </div>

                <span id="Fail"></span>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" class="btn btn-success dadosUsuario"></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="removerUsuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="removerUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removerUsuarioLabel">Certeza que deseja remover o usuario "<span class="NomeUsuario"></span>"?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" data-bs-dismiss="modal" class="btn btn-danger removerUsuarioComfirmarBnt">Confirmar</button>
            </div>
        </div>
    </div>
</div>
<div class="row m-3">
    <?php $usuarios = $_COOKIE['usuarios']; ?>
    <h4><?php echo count($usuarios); ?> usuario(s) listados</h4>
    <?php
    foreach ($usuarios as $usuario) {
    ?>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $usuario->nome; ?></h5>
                    <div class="row">
                        <div class="col-lg-12 mb-1">
                            <strong>CPF: </strong>
                            <span class="cpfspan"><?php echo $usuario->cpf; ?></span>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <strong>Endereço: </strong>
                            <span><?php echo $usuario->endereco; ?></span>
                        </div>
                    </div>
                    <a data-bs-toggle="modal" nome="<?php echo $usuario->nome ?>" cpf="<?php echo $usuario->cpf ?>" data-bs-target="#removerUsuario" class="btn btn-danger removerUsuariobnt">Remover</a>
                    <a data-bs-toggle="modal" data-bs-target="#dadosUsuario" cpf="<?php echo $usuario->cpf ?>" class="btn btn-primary editarUsuariobnt">Editar</a>
                </div>
            </div>
        </div>
    <?php
    } ?>

</div>



<script type="text/javascript" src="/Biblioteca/views/assets/js/usuarioCadastro.js"></script>