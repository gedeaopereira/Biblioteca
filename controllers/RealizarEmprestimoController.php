<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Emprestimo.php');

$controlEmp = new RealizarEmpController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch($cmd) {
        case 'realizarEmprestimo':
            $controlEmp->carregar();
            break;

    }    
} else {
    $cmd = null;
}


class RealizarEmpController{

    public function carregar () {
        $livros = Livro::getDisponiveis();
        $_COOKIE['livros'] = $livros;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/emprestimo/Principal.php');
    }


}

?>