<div>
<?php 

    $livros = $_COOKIE['livros'];
?>
    <div>
    <form id="realizarEmprestimo">
        <div class="form-group">
            <label for="cpf">Insira o CPF do Usuário</label>
            <input type="text" class="form-control" id="cpf_usuario" placeholder="123456789" data-mask-for-cpf>
        </div>
        <button type="submit" id="Buscar" class="btn btn-success">Realizar</button>
    </form>
    </div>
    <div>
        <p>Selecione os livros desejados</p>
        <table id="tabela_livros" class="display">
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
            <tbody>
                    <?php foreach ($livros as $livro) { ?>
                        <tr onclick="select(<?php echo $livro->codigo?>)" id="row_<?php echo $livro->codigo?>" >
                            <td><?php echo $livro->codigo?></td>
                            <td><?php echo $livro->titulo?></td>
                            <td><?php echo $livro->editora?></td>
                            <td><?php echo $livro->ano?></td>
                            <td><?php echo $livro->edicao?></td>
                            <td><?php echo $livro->genero?></td>
                            <td><?php echo $livro->autor?></td>
                        </tr>
                    <?php } ?>
                    </tr>
            </tbody>
        </table>
    </div>
</div>

