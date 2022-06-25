<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

session_start();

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

if ($cmd == 'login') {

    $usuario = new Usuario();
    $usuario->setCpf($_POST['cpf']);
    $usuario->setSenha($_POST['senha']);

    $login = $usuario->login();

    if (isset($login)) {
        if ($login) {
            $_SESSION['login'] = $login;
            header('Content-Type: application/json');
            echo json_encode(true);
        }else{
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

    $_COOKIE['titulo'] = 'Sistema de Bibliotecas';

    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/header.php');

    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/menu.php');

    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/dashboard.php');

    require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/footer.php');
}
