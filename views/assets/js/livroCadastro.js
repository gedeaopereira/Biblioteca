$(document).ready(function () {

    $('.cadastrarLivrobnt').on('click', function (e) {
        $('#dadosLivroLabel').text('Cadastro de livro');
        $('#editora').val();
        $('#ano').val();
        $('#edicao').val();
        $('#genero').val();
        $('#autor').val();
        $('.dadosLivro').attr('id', 'cadastrarDadosLivro').text('Cadastar');
        $('.dadosLivro').attr("disabled", true);
        $('#dadosLivro input, #dadosLivro select').each(function () {
            if ($(this).val() == '') {
                $(this).css('border-color', '');
            }
        });
    });

    $('#dadosLivroLabel').text('Alterar livro');
    $('#editora').val();
    $('#ano').val();
    $('#edicao').val();
    $('#genero').val();
    $('#autor').val();
    $('.dadosLivro').attr('id', 'cadastrarDadosLivro').text('Alterar');
    $('.dadosLivro').attr("disabled", true);
    $('#dadosLivro input, #dadosLivro select').each(function () {
        if ($(this).val() == '') {
            $(this).css('border-color', '');
        }
    });

    $('#cadastrarDadosLivro').on('click', function (e) {
        Cadastrar();
    });


});

$(document).on('keydown', '[ano]', function (e) {

    var digit = e.key.replace(/\D/g, '');

    var value = $(this).val().replace(/\D/g, '');

    $(this).mask('0000')
});

$('#dadosLivro input, #dadosLivro select').on("change blur keyup", function () {
    if ($(this).filter('[required]').val() == '') {
        $(this).css('border-color', '#dd0000');
    } else {
        $(this).css('border-color', '#198754');
    }
    var j = 0;
    $('#dadosLivro input[required], #dadosLivro select[required]').each(function () {
        if ($(this).val() == '') {
            j++
        }
    });
    if (j > 0) {
        $('.dadosLivro').attr("disabled", true);
    } else {
        $('.dadosLivro').removeAttr("disabled");
    }
})

function Cadastrar() {

    let Dados = {};
    if ($('#Dadostitulo').val() != '') {
        Dados['titulo'] = $('#Dadostitulo').val();
    }
    if ($('#Dadoseditora').val() != '') {
        Dados['editora'] = $('#Dadoseditora').val();
    }
    if ($('#Dadosano').val() != '') {
        Dados['ano'] = $('#Dadosano').val();
    }
    if ($('#Dadosedicao').val() != '') {
        Dados['edicao'] = $('#Dadosedicao').val();
    }
    if ($('#Dadosgenero').val() != '') {
        Dados['genero'] = $('#Dadosgenero').val();
    }
    if ($('#Dadosautor').val() != '') {
        Dados['autor_codigo '] = $('#Dadosautor').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/LivroController.php",
        data: { Dados: Dados, cmd: 'cadastrar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosLivro .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

}
$('.removerLivrobnt').on('click', function (e) {
    $('.removerLivroComfirmarBnt').attr('codigo',$(this).attr('codigo')) ;
    $('.tituloLivro').text($(this).attr('titulo'));
});

$('.removerLivroComfirmarBnt').on('click', function (e) {

    let Dados = {};
    Dados['codigo'] = $(this).attr('codigo');
    $.ajax({
        type: "POST",
        url: url + "/controllers/LivroController.php",
        data: { Dados: Dados, cmd: 'remover' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosLivro .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

});