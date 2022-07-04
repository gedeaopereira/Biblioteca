<div class="row shadow mt-4 p-4">
    <div class="col-md-3">
        <form id="buscarFuncionarios" class="shadow-lg p-4">
            <div class="form-group mb-3">
                <label for="cpf">CPF: </label>
                <input type="cpf" class="form-control" id="cpf" placeholder="CPF" data-mask-for-cpf>
            </div>

            <div class="form-group mb-3">
                <label for="nome">Nome: </label>
                <input type="nome" class="form-control" id="nome" placeholder="nome">
            </div>

            <button type="submit" id="Buscar" class="btn btn-success mt-3">Buscar</button>

        </form>
    </div>

    <div class="col-md-9">

        <div class="listaFuncionario">
        </div>
    </div>

    <script type="text/javascript" src="/Biblioteca/views/assets/js/funcionario.js"></script>