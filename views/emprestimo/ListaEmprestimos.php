<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');
$emps = $_COOKIE['emps'];
if (!isset($_SESSION)) {
    session_start();
}
$login = $_SESSION['login'];
?>

<ul class="list-group text-center small">
    <?php if (count($emps) > 0) { ?>
        <li class="list-group-item active">
            <div class="row">
                <p class="col"><strong>Data Início</strong></p>
                <p class="col"><strong>Data Expiração</strong></p>
                <p class="col"><strong>Data Devolução</strong></p>
                <p class="col"><strong>Situação</strong></p>
                <p class="col"><strong>Funcionário</strong></p>
                <?php if (is_a($login, "Funcionario")) { ?>
                    <p class="col"><strong>Devolução</strong></p>
                    <p class="col"><strong>Renovação</strong></p>
                    <p class="col"></p>
                <?php } ?>
            </div>
        </li>
    <?php } else { ?>
        <div>
            <p>Nenhum empréstimo para esse usuário</p>
        </div>
    <?php } ?>
    <div class="listaEmprestimosDados">
        <?php foreach ($emps as $emp) { ?>
            <li class="list-group-item">
                <div class="row">
                    <p class="col"><?php echo $emp->dataInicio->format('d/m/Y'); ?></p>
                    <p class="col"><?php echo $emp->dataExpiracao->format('d/m/Y'); ?></p>
                    <p class="col"><?php
                                    if ($emp->dataDevolucao == null) {
                                        echo 'Não devolvido';
                                    } else {
                                        echo $emp->dataDevolucao->format('d/m/Y');
                                    }
                                    ?></p>
                    <p class="col"><?php echo $emp->getSituacao(); ?></p>
                    <p class="col"><?php echo $emp->funcionarioNome; ?></p>
                    <?php if (is_a($login, "Funcionario")) { ?>
                        <div class="col">
                            <?php if ($emp->dataDevolucao == null) { ?>
                                <button class="btn btn-success" onclick="registrarDevolucao(<?php echo $emp->codigo . ', ' . $emp->usuarioCpf; ?>)">Devolver</button>
                            <?php } ?>
                        </div>
                        <div class="col">
                            <?php if ($emp->dataDevolucao == null) { ?>
                                <button class="btn btn-success" onclick="renovar(<?php echo $emp->codigo . ', ' . $emp->usuarioCpf; ?>)">Renovar</button>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <div class="col">
                        <button class="btn btn-primary" type="button" onclick="toggleLivros('livros<?php echo $emp->codigo ?>')">
                            <i class="fa-solid fa-angle-down"></i>
                        </button>


                    </div>

                    <div class="" id="livros<?php echo $emp->codigo ?>" style="display: none;">
                        <?php foreach ($emp->livros as $livro) { ?>
                            <div class="card small">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            <strong>Código: </strong>
                                            <span><?php echo $livro->codigo; ?></span>
                                        </div>
                                        <div class="col">
                                            <strong>Titulo: </strong>
                                            <span><?php echo $livro->titulo; ?></span>
                                        </div>
                                        <div class="col">
                                            <strong>Edição: </strong>
                                            <span><?php echo $livro->edicao; ?></span>
                                        </div>
                                        <div class="col">
                                            <strong>Editora: </strong>
                                            <span><?php echo $livro->editora; ?></span>
                                        </div>
                                        <div class="col">
                                            <strong>Ano: </strong>
                                            <span><?php echo $livro->ano; ?></span>
                                        </div>
                                        <div class="col">
                                            <strong>Autor: </strong>
                                            <span><?php echo $livro->autor; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </li>
        <?php } ?>
    </div>
</ul>