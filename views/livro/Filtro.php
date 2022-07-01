<div class="row shadow mt-4 p-4">
    <div class="col-md-3 shadow-lg p-4">
        <form id="buscarLivros">
            <div class="form-group mb-3">
                <label for="titulo">Titulo: </label>
                <input type="titulo" class="form-control" id="titulo" placeholder="Titulo">
            </div>

            <div class="form-group mb-3">
                <label for="ano">Ano: </label>
                <input type="text" class="form-control" id="ano" placeholder="Ano">
            </div>
            <div class="form-group mb-3">
                <label for="editora">Editora: </label>
                <select type="editora" class="form-control" id="Editora" multiple>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="genero">Genero: </label>
                <select type="genero" class="form-control" id="Genero" multiple>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="autor">Autor: </label>
                <select type="autor" class="form-control" id="Autor" multiple>
                </select>
            </div>

            <button type="submit" id="Buscar" class="btn btn-success mt-3">Buscar</button>



        </form>
    </div>

    <div class="col-md-9">
        <div class="px-5 py-3">
        </div>
        <div class="listaLivro">
        </div>
    </div>

    <script type="text/javascript" src="/Biblioteca/views/assets/js/livro.js"></script>