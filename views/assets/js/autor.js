$(document).ready(function () {
    listar();

    $('#buscarAutors').submit(function (e) {
        e.preventDefault();
        listar();
    });

});

function listar() {
    let filtro = {};
    if ($('#nome').val() != '') {
        filtro['nome'] = $('#nome').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/AutorController.php",
        data: { filtro: filtro, cmd: 'listar' },
        beforeSend: function () {
            $('.listaAutor').html('');
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $('.listaAutor').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    });
}

