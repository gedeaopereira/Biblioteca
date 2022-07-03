<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');

$controlLivro = new LivroController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'livros':
            $controlLivro->carregar();
            break;

        case 'listar':
            if (isset($_POST['filtro'])) {
                $controlLivro->listar($_POST['filtro']);
            } else {
                $controlLivro->listar();
            }
            break;

        case 'cadastrar':
            $controlLivro->cadastrar($_POST['Dados']);
            break;
        case 'remover':
            $controlLivro->remover($_POST['Dados']);
            break;
        case 'alterar':
            $controlLivro->alterar($_POST['Dados']);
            break;
        case 'livroByCodigo':
            $controlLivro->livroByCodigo($_POST['Dados']);
            break;
    }
} else {
    $cmd = null;
    $controlLivro->listar();
}


class LivroController
{

    public function carregar()
    {
        //SELECT `ano` FROM `livro` GROUP by ano;
        $ano = Livro::byGrupo('l.ano', ['l.ano']);
        $_COOKIE['ano'] = $ano;

        //SELECT `editora` FROM `livro` GROUP by editora;
        $editora = Livro::byGrupo('l.editora', ['l.editora']);
        $_COOKIE['editora'] = $editora;

        //SELECT `genero` FROM `livro` GROUP by genero; 
        $genero = Livro::byGrupo('l.genero', ['l.genero']);
        $_COOKIE['genero'] = $genero;

        //SELECT `autor` FROM `livro` GROUP by autor;
        $autor = Livro::byGrupo('a.nome', ['a.nome as a_nome,a.codigo as a_codigo']);
        $_COOKIE['autor'] = $autor;

        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Filtro.php');
        //require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Cadastro.php');
    }

    public function listar($data = null)
    {
        if (is_null($data)) {
            $livros = Livro::fetchAll();
        } else {
            $livros = Livro::filter($data);
        }

        //SELECT `autor` FROM `livro` GROUP by autor;
        $autor = Livro::byGrupo('a.nome', ['a.nome as a_nome,a.codigo as a_codigo']);
        $_COOKIE['autor'] = $autor;

        $_COOKIE['livros'] = $livros;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/Lista.php');
    }

    public function cadastrar($dados)
    {

        Livro::cadastrar($dados);

        self::carregar();
    }

    public function alterar($dados)
    {

        Livro::alterar($dados);

        self::carregar();
    }
    
    public function remover($Dados)
    {

        Livro::remover($Dados);

        self::carregar();
    }

    public function livroByCodigo($Dados)
    {
        $Livro = Livro::livroByCodigo($Dados);
        header('Content-Type: application/json');
        echo json_encode($Livro);
    }
}
