<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
?>

<div class="d-flex justify-content-around px-2">
<?php 
    $livros = Livro::fetchAll();
    foreach ($livros as $livro) {
        echo "    
            <div class=\"card\" style=\"width: 350px;\">
                <div class=\"card-body\">
                    <h5 class=\"card-title\">{$livro->titulo}</h5>
                    <div class=\"row\">
                        <div class=\"col-lg-6\">
                            <strong>Editora: </strong>
                            <span>{$livro->editora}</span>
                        </div>
                        <div class=\"col-lg-6\">
                            <strong>Ano: </strong>
                            <span>{$livro->ano}</span>
                        </div>
                        <div class=\"col-lg-6\">
                            <strong>Edição: </strong>
                            <span>{$livro->edicao}</span>
                        </div>
                        <div class=\"col-lg-6\">
                            <strong>Gênero: </strong>
                            <span>{$livro->genero}</span>
                        </div>
                        <div class=\"col-lg-6\">
                            <strong>Autor: </strong>
                            <span>{$livro->autor}</span>
                        </div>
                    </div>
                    <a href=\"#\" class=\"btn btn-primary\">Editar</a>
                </div>
            </div>
            "; 
    }
    
?>

</div>

