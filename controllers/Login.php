<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

$loginController = new Login();
$loginController->index();
class Login
{

    public function index()
    {

        if (!isset($_SESSION)) {
            session_start();
        }

        if (isset($_SESSION['login'])) {
            $login = $_SESSION['login'];
        } else {
            $login = null;
        }
        if (isset($_POST['cmd'])) {
            $cmd = $_POST['cmd'];
        } else {
            $cmd = null;
        }


        if ($cmd == 'login_usuario') {

            $login = Usuario::login($_POST['cpf'], $_POST['senha']);
            if (isset($login)) {
                if ($login) {
                    $_SESSION['login'] = $login;
                    header('Content-Type: application/json');
                    echo json_encode(true);
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(false);
                }
            }
        } else if ($cmd == 'login_funcionario') {

            $login = Funcionario::login($_POST['cpf'], $_POST['senha']);
            if (isset($login)) {
                if ($login) {
                    $_SESSION['login'] = $login;
                    header('Content-Type: application/json');
                    echo json_encode(true);
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(false);
                }
            }
        } else if (($login == null && $cmd == null) | $cmd == 'logout') {

            unset($_SESSION['login']);

            $_COOKIE['titulo'] = 'Sistema de Bibliotecas';

            require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/header.php');

            require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/Login.php');

            require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/footer.php');
        } else {
            switch ($cmd) {
                case 'livros':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/LivroController.php');
                    break;
                case 'emprestimos':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/EmprestimoController.php');
                    break;
                case 'carregarEmprestimos':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/RealizarEmprestimoController.php');
                    break;
                case 'usuarios':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/UsuarioController.php');
                    break;
                case 'funcionarios':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/FuncionarioController.php');
                    break;
                case 'autores':
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/controllers/AutorController.php');
                    break;
                default:
                    $_COOKIE['titulo'] = 'Sistema de Bibliotecas';
                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/header.php');

                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/menu.php');

                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/dashboard.php');

                    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/footer.php');
            }
        }
    }
}
