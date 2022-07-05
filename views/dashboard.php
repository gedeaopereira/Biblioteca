<?php

require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
?>

<main class="container" id="conteudo">
    <div class="container-fluid dashboard text-center m-4 p-4 shadow">
        <div class="row mb-4 justify-content-md-center">
            <div class="col-md-4">
                <div class="card">
                    <i class="fa-solid fa-list-check"></i>
                    <div onclick="Navegacao('emprestimos')" class="card-body">
                        <a href="#" class="card-link">
                            Lista de Empréstimos
                        </a>
                    </div>
                </div>
            </div>
            <?php if (is_a($login, "Funcionario")) { ?>
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-book-medical"></i>
                        <div onclick="Navegacao('carregarEmprestimos')" class="card-body">
                            <a href="#" class="card-link">
                                Realizar Empréstimo
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="col-md-4">
                <div class="card">
                    <i class="fa-solid fa-book"></i>
                    <div onclick="Navegacao('livros')" class="card-body">
                        <a href="#" class="card-link">
                            Livros
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php if (is_a($login, "Funcionario")) { ?>
            <div class="row justify-content-md-center">
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-user-check"></i>
                        <div onclick="Navegacao('usuarios')" class="card-body">
                            <a href="#" class="card-link">
                                Usuarios
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-briefcase"></i>
                        <div onclick="Navegacao('funcionarios')" class="card-body">
                            <a href="#" class="card-link">
                                Funcionarios
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-briefcase"></i>
                        <div onclick="Navegacao('autores')" class="card-body">
                            <a href="#" class="card-link">
                                Autores
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        <?php } ?>
    </div>
</main>