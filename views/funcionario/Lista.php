<div class="row shadow m-4 p-2">
    <div class="col m-3">
        <button type="button" class="btn btn-success cadastrarFuncionariobnt" data-bs-toggle="modal" id="" data-bs-target="#dadosFuncionario">
            Cadastrar
        </button>
    </div>
</div>
<div class="modal fade" id="dadosFuncionario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="dadosFuncionarioLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dadosFuncionarioLabel"></h5>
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
                <span id="Fail"></span>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" class="btn btn-success dadosFuncionario"></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="removerFuncionario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="removerFuncionarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removerFuncionarioLabel">Certeza que deseja remover o funcionario "<span class="NomeFuncionario"></span>"?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Cancelar</button>
                <button id="" type="button" data-bs-dismiss="modal" class="btn btn-danger removerFuncionarioComfirmarBnt">Confirmar</button>
            </div>
        </div>
    </div>
</div>
<div class="row m-3">
    <?php $funcionarios = $_COOKIE['funcionarios']; ?>
    <h4><?php echo count($funcionarios); ?> funcionario(s) listados</h4>
    <?php
    foreach ($funcionarios as $funcionario) {
    ?>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $funcionario->nome; ?></h5>
                    <div class="row">
                        <div class="col-lg-12 mb-1">
                            <strong>CPF: </strong>
                            <span class="cpfspan"><?php echo $funcionario->cpf; ?></span>
                        </div>
                    </div>
                    <a data-bs-toggle="modal" nome="<?php echo $funcionario->nome ?>" cpf="<?php echo $funcionario->cpf ?>" data-bs-target="#removerFuncionario" class="btn btn-danger removerFuncionariobnt">Remover</a>
                    <a data-bs-toggle="modal" data-bs-target="#dadosFuncionario" cpf="<?php echo $funcionario->cpf ?>" class="btn btn-primary editarFuncionariobnt">Editar</a>
                </div>
            </div>
        </div>
    <?php
    } ?>

</div>



<script type="text/javascript" src="/Biblioteca/views/assets/js/funcionarioCadastro.js"></script>