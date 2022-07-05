<?php

$livros = $_COOKIE['livros'];
?>
<h2>Selecione os livros desejados</h2>
<table id="tabela_livros" class="table table-sm display shadow p-3">
    <thead>
        <tr>
            <th>Código</th>
            <th>Título</th>
            <th>Editora</th>
            <th>Ano</th>
            <th>Edição</th>
            <th>Gênero</th>
            <th>Autor</th>

        </tr>
    </thead>
    <tbody class="livrosDisponiveis">
        <?php foreach ($livros as $livro) { ?>
            <tr onclick="select(<?php echo $livro->codigo ?>)" id="row_<?php echo $livro->codigo ?>">
                <td class="codigo"><?php echo $livro->codigo ?></td>
                <td class="titulo"><?php echo $livro->titulo ?></td>
                <td><?php echo $livro->editora ?></td>
                <td><?php echo $livro->ano ?></td>
                <td><?php echo $livro->edicao ?></td>
                <td><?php echo $livro->genero ?></td>
                <td><?php echo $livro->autor ?></td>
            </tr>
        <?php } ?>
        </tr>
    </tbody>
</table>
<div class="row shadow-lg p-3">
    <h4>Dados do Empréstimo</h4>
    <div class="col-md-9 shadow">
        <h5>Livros Selecionados</h5>
        <table class="table table-sm table-striped">
            <thead class="thead-dark">
                <th>Código</th>
                <th>Título</th>
            </thead>
            <tbody class="livrosSelecionados">

            </tbody>
        </table>
    </div>
    <div class="col-md-3 shadow">
        <form id="realizarEmprestimo">
            <div class="form-group my-3">
                <label for="cpf">Insira o CPF do Usuário</label>
                <input type="text" class="form-control" id="cpf_usuario" placeholder="123.456.789.99" data-mask-for-cpf required>
            </div>
            <button type="submit" disabled id="Buscar" class="btn btn-success">Realizar</button>
        </form>
    </div>
</div>
<script type="text/javascript" src="/Biblioteca/views/assets/js/realizarEmprestimo.js"></script>