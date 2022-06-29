$(document).ready(function() {       
     listar();

    $('#buscarLivros').submit(function(e) {
        e.preventDefault();
        listar();
    });
    $('#cadastro').submit(function(e) {
        e.preventDefault();
        cadastro();
    });
});


function listar() {
    let filtro = {};

    if($('#titulo').val() != '') {
        filtro['l.titulo'] = $('#titulo').val();
    }
    if($('#ano').val() != '') {
        filtro['l.ano'] = $('#ano').val();
    }
    if($('#editora').val() != '') {
        filtro['l.editora'] = $('#editora').val();
    }
    if($('#genero').val() != '') {
        filtro['l.genero'] = $('#genero').val();
    }
    if($('#autor').val() != '') {
        filtro['a.nome'] =$('#autor').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/LivroController.php",
        data: {filtro: filtro, cmd: 'listar'},
        beforeSend: function() {
            $('.listaLivro').html('');
            $('#Caregando').css("display", "block");
        },
        success: function(response) {
            $('.listaLivro').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function(request, jqXHR, textStatus, errorThrown) {
          
            $('#Caregando').css("display", "none");
        }
    });   
}
