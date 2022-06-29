<div class="row">
    <div class="col-3">
    <form id="buscarLivros">
    <div class="form-group">
            <label for="titulo">titulo</label>
            <input type="titulo" class="form-control" id="titulo" placeholder="titulo">
        </div>
    
        <div class="form-group">
            <label for="ano">ano</label>
            <input type="text" class="form-control" id="ano" placeholder="ano" >
        </div>
        <div class="form-group">
            <label for="editora">editora</label>
            <select type="editora" class="form-control" id="editora"  multiple>
            </select>
        </div>
    
        <div class="form-group">
            <label for="genero">genero</label>
            <select type="genero" class="form-control" id="genero"  multiple>
            </select>
        </div>
        
        <div class="form-group">
            <label for="autor">autor</label>
            <select type="autor" class="form-control" id="autor" multiple>
                
        </select>
        </div>    

        <button type="submit" id="Buscar" class="btn btn-success">Buscar</button>
        
    </form>
</div>

<div class="col-9">
    <div class="px-5 py-3">
        <button class="btn btn-primary" onclick="cadastro()">Cadastrar</button>
    </div>
    <div class="listaLivro">
        
    </div>
</div>

<script type="text/javascript" src="/Biblioteca/views/assets/js/livro.js"></script>