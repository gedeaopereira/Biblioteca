$(document).ready(function () {
    listar();

    $('#buscarFuncionarios').submit(function (e) {
        e.preventDefault();
        listar();
    });

});

function listar() {
    let filtro = {};
    if ($('#cpf').val() != '') {
        filtro['cpf'] = $('#cpf').unmask().val();
    }
    if ($('#nome').val() != '') {
        filtro['nome'] = $('#nome').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/FuncionarioController.php",
        data: { filtro: filtro, cmd: 'listar' },
        beforeSend: function () {
            $('.listaFuncionario').html('');
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#cpf").mask('000.000.000-00');
            $('.listaFuncionario').html(response);
            $('.cpfspan').mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $("#cpf").mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        }
    });
}

