<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');
?>

<nav class="navbar navbar-dark bg-dark navbar-expand-md">
    <a class="navbar-brand" href="#" onclick="window.location.reload()">Sistema de Bibliotecas</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" onclick="Navegacao('emprestimos')">Empréstimos</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="Navegacao('livros')" >Livros</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Usuários</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Funcionários</a>
            </li>
            <div class="form-group">
                <button type="submit" id="logout" class="btn btn-primary">Sair</button>
            </div>

                <div class="d-flex mx-3 align-items-center nav-item text-light">
                <?php
                if(is_a($login, "Funcionario")){
                    echo("Logado como funcionário: " . $login->nome);
                } else if (is_a($login, "Usuario")){
                    echo(" Logado como usuário: " . $login->nome);
                }
                ?>
                </div>
        </ul>
    </div>
</nav>