<div class="d-flex justify-content-around px-2">
<?php 
    $livros = $_COOKIE['livros'];
    foreach ($livros as $livro) {
    ?>    

    <div class="card" style="width: 350px;">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $livro->titulo;?></h5>
                    <div class="row">  
                        <div class="col-lg-6">
                            <strong>Editora: </strong>
                            <span><?php echo $livro->editora;?></span>
                        </div>
                        <div class="col-lg-6">
                            <strong>Ano: </strong>
                            <span><?php echo $livro->ano;?></span>
                        </div>
                        <div class="col-lg-6">
                            <strong>Edição: </strong>
                            <span><?php echo $livro->edicao;?></span>
                        </div>
                        <div class="col-lg-6">
                            <strong>Gênero: </strong>
                            <span><?php echo $livro->genero;?></span>
                        </div>
                        <div class="col-lg-6">
                            <strong>Autor: </strong>
                            <span><?php echo $livro->autor;?></span>
                        </div>
                    </div>
                    <a href="#" class="btn btn-primary">Editar</a>
                </div>
            </div>
            <?php
}?>
    

</div>

