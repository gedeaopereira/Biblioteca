<div id="main">
    <div class="row shadow mt-4 p-4">
        <div class="col-md-3">
            <form id="buscarUsuario" class="shadow-lg p-4">
                <div class="form-group mb-3">
                    <label for="cpf">Insira o CPF do Usuário</label>
                    <input type="text" class="form-control" id="cpf" placeholder="123.456.789.99" data-mask-for-cpf>
                </div>
                <button type="submit" id="Buscar" class="btn btn-success">Buscar</button>
            </form>
        </div>

        <div class="col-md-9">
            <div class="listaEmprestimos">

            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="/Biblioteca/views/assets/js/emprestimo.js"></script>