<?php
$emps = $_COOKIE['emps'];
?>

<ul class="list-group text-center">
    <?php if (count($emps)>0) { ?> 
    <li class="list-group-item active" >
        <div class="row">
            <p class="col"><strong>Data Início</strong></p>
            <p class="col"><strong>Data Expiração</strong></p>
            <p class="col"><strong>Data Devolução</strong></p>
            <p class="col"><strong>Situação</strong></p>
            <p class="col"><strong>Funcionário</strong></p>
            <p class="col"><strong>Registrar Devolução</strong></p>
        </div>
    </li>
    <?php } else { ?> 
        <div><p>Nenhum empréstimo para esse usuário</p></div>
    <?php } ?>

    <?php foreach($emps as $emp) {?>
        <li class="list-group-item" onclick="toggleLivros('livros_<?php echo $emp->codigo ?>')">
            <div class="row">
                <p class="col"><?php echo $emp->dataInicio->format('d/m/Y'); ?></p>
                <p class="col"><?php echo $emp->dataExpiracao->format('d/m/Y'); ?></p>
                <p class="col"><?php 
                                    if ($emp->dataDevolucao == null){
                                        echo 'Não devolvido' ;
                                    } else {
                                        echo $emp->dataDevolucao->format('d/m/Y'); 
                                    }
                                ?></p>
                <p class="col"><?php echo $emp->getSituacao(); ?></p>
                <p class="col"><?php echo $emp->funcionarioNome; ?></p>
                <div class="col">
                    <?php if ($emp->dataDevolucao == null) { ?>
                        <button class="btn btn-success">Devolver</button>
                    <?php } ?>
                </div>
            </div>
        </li>
        <div class="px-5" id="livros_<?php echo $emp->codigo ?>" style="display:none;">
            <?php foreach($emp->livros as $livro) { ?>
            <div class="card small">
                <div class="card-body">
                    <div class="row">  
                    <div class="col">
                            <strong>Código: </strong>
                            <span><?php echo $livro->codigo;?></span>
                        </div>
                        <div class="col">
                            <strong>Titulo: </strong>
                            <span><?php echo $livro->titulo;?></span>
                        </div>
                        <div class="col">
                            <strong>Editora: </strong>
                            <span><?php echo $livro->editora;?></span>
                        </div>
                        <div class="col">
                            <strong>Ano: </strong>
                            <span><?php echo $livro->ano;?></span>
                        </div>
                        <div class="col">
                            <strong>Autor: </strong>
                            <span><?php echo $livro->autor;?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>

        </div>
        
    <?php } ?>
</ul>

