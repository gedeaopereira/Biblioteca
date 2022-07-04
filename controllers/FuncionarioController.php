<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

$controlFuncionario = new FuncionarioController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'funcionarios':
            $controlFuncionario->carregar();
            break;

        case 'listar':
            if (isset($_POST['filtro'])) {
                $controlFuncionario->listar($_POST['filtro']);
            } else {
                $controlFuncionario->listar();
            }
            break;

        case 'cadastrar':
            $controlFuncionario->cadastrar($_POST['Dados']);
            break;
        case 'remover':
            $controlFuncionario->remover($_POST['Dados']);
            break;
        case 'alterar':
            $controlFuncionario->alterar($_POST['Dados']);
            break;
        case 'FuncionarioBycpf':
            $controlFuncionario->FuncionarioBycpf($_POST['Dados']);
            break;
    }
} else {
    $cmd = null;
    $controlFuncionario->listar();
}


class funcionarioController
{

    public function carregar()
    {
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/funcionario/Filtro.php');
    }

    public function listar($data = null)
    {
        if (is_null($data)) {
            $funcionarios = Funcionario::fetchAll();
        } else {
            $funcionarios = Funcionario::filter($data);
        }

        $_COOKIE['funcionarios'] = $funcionarios;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/funcionario/Lista.php');
    }

    public function cadastrar($dados)
    {

        Funcionario::cadastrar($dados);

        self::carregar();
    }

    public function alterar($dados)
    {

        Funcionario::alterar($dados);

        self::carregar();
    }

    public function remover($Dados)
    {

        Funcionario::remover($Dados);

        self::carregar();
    }

    public function FuncionarioBycpf($Dados)
    {
        $funcionario = Funcionario::FuncionarioBycpf($Dados);
        header('Content-Type: application/json');
        echo json_encode($funcionario);
    }
}
