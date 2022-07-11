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
            $controlAutor->cadastrar($_POST['Dados']);
            break;
        case 'remover':
            $controlAutor->remover($_POST['Dados']);
            break;
        case 'alterar':
            $controlAutor->alterar($_POST['Dados']);
            break;
        case 'AutorByCodigo':
            $controlAutor->AutorByCodigo($_POST['Dados']);
            break;
    }
} else {
    $cmd = null;
    $controlAutor->listar();
}


class autorController
{

    public function carregar()
    {
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/autor/Filtro.php');
    }

    public function listar($data = null)
    {
        if (is_null($data)) {
            $autors = Autor::fetchAll();
        } else {
            $autors = Autor::filter($data);
        }

        $_COOKIE['autors'] = $autors;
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

    public function AutorByCodigo($Dados)
    {
        $autor = Autor::AutorByCodigo($Dados);
        header('Content-Type: application/json');
        echo json_encode($autor);
    }
}
