<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');

$controlUsuario = new UsuarioController();

if (isset($_POST['cmd'])) {
    $cmd = $_POST['cmd'];
    switch ($cmd) {
        case 'usuarios':
            $controlUsuario->carregar();
            break;

        case 'listar':
            if (isset($_POST['filtro'])) {
                $controlUsuario->listar($_POST['filtro']);
            } else {
                $controlUsuario->listar();
            }
            break;

        case 'cadastrar':
            $controlUsuario->cadastrar($_POST['Dados']);
            break;
        case 'remover':
            $controlUsuario->remover($_POST['Dados']);
            break;
        case 'alterar':
            $controlUsuario->alterar($_POST['Dados']);
            break;
        case 'UsuarioBycpf':
            $controlUsuario->UsuarioBycpf($_POST['Dados']);
            break;
    }
} else {
    $cmd = null;
    $controlUsuario->listar();
}


class usuarioController
{

    public function carregar()
    {
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/usuario/Filtro.php');
    }

    public function listar($data = null)
    {
        if (is_null($data)) {
            $usuarios = Usuario::fetchAll();
        } else {
            $usuarios = Usuario::filter($data);
        }

        $_COOKIE['usuarios'] = $usuarios;
        require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/usuario/Lista.php');
    }

    public function cadastrar($dados)
    {

        Usuario::cadastrar($dados);

        self::carregar();
    }

    public function alterar($dados)
    {

        Usuario::alterar($dados);

        self::carregar();
    }
    
    public function remover($Dados)
    {

        Usuario::remover($Dados);

        self::carregar();
    }

    public function UsuarioBycpf($Dados)
    {
        $usuario = Usuario::UsuarioBycpf($Dados);
        header('Content-Type: application/json');
        echo json_encode($usuario);
    }
}
