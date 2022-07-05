<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Emprestimo.php');
$controlEmp = new EmpController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'emprestimos':
            if (is_a($login, "Funcionario")) {
                $controlEmp->carregar();
            } else {
                if (is_a($login, "Usuario")) {
                    $controlEmp->listar($login->cpf);
                    echo '<script type="text/javascript" src="/Biblioteca/views/assets/js/emprestimo.js"></script>';
                }
            }
            break;
        case 'listar':
            $controlEmp->listar($_POST['cpf']);
            break;
        case 'registrarDevolucao':
            $controlEmp->registrarDevolucao($_POST['codigo'], $_POST['cpf']);
            break;
        case 'renovar':
            $controlEmp->renovar($_POST['codigo'], $_POST['cpf']);
            break;
    }
} else {
    $cmd = null;
}


class EmpController
{

    public function carregar()
    {

        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/emprestimo/Principal.php');
    }

    public function listar($cpf)
    {
        $emps = Emprestimo::getByCpf($cpf);

        $_COOKIE['emps'] = $emps;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/emprestimo/ListaEmprestimos.php');
    }

    public function registrarDevolucao($codigo, $cpf)
    {
        $emps['error'] = Emprestimo::registrarDevolucao($codigo)->errorInfo();
        $emps['emps'] = Emprestimo::getByCpf($cpf);
        header('Content-Type: application/json');
        echo json_encode($emps);
        //self::listar($cpf);
    }
    public function renovar($codigo, $cpf)
    {
        $emps['error'] = Emprestimo::renovacao($codigo)->errorInfo();
        $emps['emps'] = Emprestimo::getByCpf($cpf);
        header('Content-Type: application/json');
        echo json_encode($emps);
        //self::listar($cpf);
    }
}
