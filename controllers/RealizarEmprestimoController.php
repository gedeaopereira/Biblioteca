<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Emprestimo.php');

$realizarEmp = new RealizarEmpController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch($cmd) {
        case 'realizarEmprestimo':
            $realizarEmp->carregar();
            break;

    }    
} else {
    $cmd = null;
}


class RealizarEmpController{

    public function carregar () {
        $livros = Livro::getDisponiveis();
        $_COOKIE['livros'] = $livros;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/emprestimo/RealizarEmprestimo.php');
    }


}

?>
<script type="text/javascript" src="/Biblioteca/views/assets/js/realizarEmprestimo.js"></script>
