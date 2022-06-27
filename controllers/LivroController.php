<?php 

$_COOKIE['titulo'] = 'Lista de Livros';

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/header.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/menu.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/livro/lista.php');

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/views/include/footer.php');
    
?>