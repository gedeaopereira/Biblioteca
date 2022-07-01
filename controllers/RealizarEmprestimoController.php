<div class="main">
<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Emprestimo.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

if(session_id() == '') session_start();

$realizarEmp = new RealizarEmpController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch($cmd) {
        case 'carregarEmprestimos':
            $realizarEmp->carregar();
            break;
        case 'realizarEmprestimo':
            if(array_key_exists('selected', $_POST)) {
                $livros = $_POST['selected'];
            } else {
                $livros = array();
            }
            $user = $_SESSION['login'];
            $realizarEmp->realizar($_SESSION['login']->cpf, $_POST['cpf_usuario'], $livros);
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

    public function realizar ($cpfFuncionario, $cpfUsuario, $cod_livros) {
        Emprestimo::realizar($cpfFuncionario, $cpfUsuario, $cod_livros);
        self::carregar();
    }


}

?>

</div>
<script type="text/javascript" src="/Biblioteca/views/assets/js/realizarEmprestimo.js"></script>
