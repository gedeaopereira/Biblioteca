<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');
?>

<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#" onclick="window.location.reload()">Sistema de Bibliotecas</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item active">
                    <a class="nav-link" href="#" onclick="Navegacao('emprestimos')">Lista de Empréstimos</span></a>
                </li>
                <?php
                if (is_a($login, "Funcionario")) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="Navegacao('carregarEmprestimos')">Realizar Empréstimo</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="Navegacao('livros')">Livros</a>
                </li>
                <?php
                if (is_a($login, "Funcionario")) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="Navegacao('usuarios')">Usuários</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="Navegacao('funcionarios')">Funcionários</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="Navegacao('autores')">Autores</a>
                    </li>
                <?php } ?>
                <div class="d-flex mx-3 align-items-center nav-item text-light">
                    <?php
                    if (is_a($login, "Funcionario")) {
                        echo ("Logado como funcionário: " . $login->nome);
                    } else if (is_a($login, "Usuario")) {
                        echo (" Logado como usuário: " . $login->nome);
                    }
                    ?>
                </div>
                <div class="form-group">
                    <button type="submit" id="logout" class="btn btn-primary">Sair</button>
                </div>

            </ul>
        </div>
    </div>
</nav>