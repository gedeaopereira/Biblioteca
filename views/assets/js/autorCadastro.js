$(document).ready(function () {

    $('.cadastrarAutorbnt').on('click', function (e) {
        $('#dadosAutorLabel').text('Cadastro de Autor');
        $('#DadosNome').val('');
        $('.dadosAutor').attr('codigo', null);
        $('.dadosAutor').attr('id', 'cadastrarDadosAutor').text('Cadastar').on('click', function (e) {
            cadastrarAutor();
        });;
        $('.dadosAutor').attr("disabled", true);
        $('#dadosAutor input, #dadosAutor select').each(function () {
            if ($(this).val() == '') {
                $(this).css('border-color', '');
            }
        });
    });

    $('.editarAutorbnt').on('click', function (e) {
        $('#DadosNome').val('');
        $('.dadosAutor').attr('codigo', null);
        let Dados = {};
        Dados['codigo'] = $(this).attr('codigo');
        $.ajax({
            type: "POST",
            url: url + "/controllers/AutorController.php",
            data: { Dados: Dados, cmd: 'AutorByCodigo' },
            beforeSend: function () {
                $('#Caregando').css("display", "block");
            },
            success: function (data) {
                Autor = data[0];
                console.log(data);
                $('#DadosNome').val(Autor['nome']);
                $('#dadosAutorLabel').text('Alterar Autor');
                $('.dadosAutor').attr('id', 'alterarDadosAutor').attr('codigo', Autor['codigo']).text('Alterar').on('click', function (e) {
                    alterarAutor();
                });;
                $('.dadosAutor').attr("disabled", false);
                $('#dadosAutor input, #dadosAutor select').each(function () {
                    if ($(this).val() == '') {
                        $(this).css('border-color', '');
                    }
                });
                $('#Caregando').css("display", "none");
            },
            error: function (request, jqXHR, textStatus, errorThrown) {
                $('#Caregando').css("display", "none");
            }
        });
    });

});

$('#dadosAutor input, #dadosAutor select').on("change blur keyup", function () {
    if ($(this).filter('[required]').val() == '') {
        $(this).css('border-color', '#dd0000');
    } else {
        $(this).css('border-color', '#198754');
    }
    var j = 0;
    $('#dadosAutor input[required], #dadosAutor select[required]').each(function () {
        if ($(this).val() == '') {
            j++
        }
    });
    if (j > 0) {
        $('.dadosAutor').attr("disabled", true);
    } else {
        $('.dadosAutor').removeAttr("disabled");
    }
})

function cadastrarAutor() {

    let Dados = {};
    if ($('#DadosNome').val() != '') {
        Dados['nome'] = $('#DadosNome').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/AutorController.php",
        data: { Dados: Dados, cmd: 'cadastrar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosAutor .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    });

}

function alterarAutor() {

    let Dados = {};
    Dados['codigoOld'] = $('#alterarDadosAutor').attr('codigo');

    if ($('#DadosNome').val() != '') {
        Dados['nome'] = $('#DadosNome').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/AutorController.php",
        data: { Dados: Dados, cmd: 'alterar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosAutor .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    });

}

$('.removerAutorbnt').on('click', function (e) {
    $('.removerAutorComfirmarBnt').attr('codigo', $(this).attr('codigo'));
    $('.NomeAutor').text($(this).attr('nome'));
});

$('.removerAutorComfirmarBnt').on('click', function (e) {

    let Dados = {};
    Dados['codigo'] = $(this).attr('codigo');
    $.ajax({
        type: "POST",
        url: url + "/controllers/AutorController.php",
        data: { Dados: Dados, cmd: 'remover' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosAutor .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

});