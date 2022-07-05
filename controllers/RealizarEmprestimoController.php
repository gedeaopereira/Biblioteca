
<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Emprestimo.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

if (!isset($_SESSION)) {
    session_start();
}

$realizarEmp = new RealizarEmpController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'carregarEmprestimos':
            $realizarEmp->carregar();
            break;
        case 'realizarEmprestimo':
            if (array_key_exists('selected', $_POST)) {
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


class RealizarEmpController
{

    public function carregar()
    {
        $livros = Livro::getDisponiveis();
        $_COOKIE['livros'] = $livros;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/emprestimo/RealizarEmprestimo.php');
    }

    public function realizar($cpfFuncionario, $cpfUsuario, $cod_livros)
    {
        $dados['Emp'] = Emprestimo::realizar($cpfFuncionario, $cpfUsuario, $cod_livros);
        //self::carregar();
        $dados['livros'] = Livro::getDisponiveis();
        header('Content-Type: application/json');
        echo json_encode($dados);
    }
}

?>

