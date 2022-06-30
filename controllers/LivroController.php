<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');

$controlLivro = new LivroController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch($cmd) {
        case 'livros':
            $controlLivro->carregar();
            break;

        case 'listar':
            if(isset($_POST['filtro'])){
                $controlLivro->listar($_POST['filtro']);
            } else {
                $controlLivro->listar();
            }
            break;
    }    
} else {
    $cmd = null;
    $controlLivro->listar();
}


class LivroController{

    public function carregar () {
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Filtro.php');
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Cadastro.php');
    }

    public function listar ($data=null){
        if(is_null($data)){
            $livros = Livro::fetchAll();
        } else {
            $livros = Livro::filter($data);
        }

        $_COOKIE['livros'] = $livros;        
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Lista.php');
    }

}

?>