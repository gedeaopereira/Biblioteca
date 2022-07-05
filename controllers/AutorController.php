<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Autor.php');

$controlAutor = new AutorController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'autores':
            $controlAutor->carregar();
            break;

        case 'listar':
            if (isset($_POST['filtro'])) {
                $controlAutor->listar($_POST['filtro']);
            } else {
                $controlAutor->listar();
            }
            break;

        case 'cadastrar':
            $ControlAutor->cadastrar($_POST['Dados']);
            break;
        case 'remover':
            $ControlAutor->remover($_POST['Dados']);
            break;
        case 'alterar':
            $ControlAutor->alterar($_POST['Dados']);
            break;
        case 'autorByCodigo':
            $ControlAutor->autorBycodigo($_POST['Dados']);
            break;

    }
} else {
    $cmd = null;
    $ControlAutor->listar();
}


class AutorController
{

    public function carregar()
    {
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/autor/Filtro.php');
    }

    public function listar()
    {
        $autores = Autor::fetchAll();
        $_COOKIE['autores'] = $autores;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/autor/Lista.php');
    }

    public function cadastrar($dados)
    {

        Autor::cadastrar($dados);

        self::carregar();
    }

    public function alterar($dados)
    {

        Autor::alterar($dados);

        self::carregar();
    }

    public function remover($Dados)
    {

        Autor::remover($Dados);

        self::carregar();
    }

    public function autorBycodigo($Dados)
    {
        $autor = Autor::getByCodigo($Dados);
        header('Content-Type: application/json');
        echo json_encode($autor);
    }

}
