$(document).ready(function () {

    $('.cadastrarLivrobnt').on('click', function (e) {
        $('#dadosLivroLabel').text('Cadastro de livro');
        $('#Dadostitulo').val('');
        $('#Dadoseditora').val('');
        $('#Dadosano').val('');
        $('#Dadosedicao').val('');
        $('#Dadosgenero').val('');
        $('#Dadosautor').val('');
        $('.dadosLivro').attr('id', 'cadastrarDadosLivro').attr('codigo', null).text('Cadastar').on('click', function (e) {
            cadastrarLivro();
        });;
        $('.dadosLivro').attr("disabled", true);
        $('#dadosLivro input, #dadosLivro select').each(function () {
            if ($(this).val() == '') {
                $(this).css('border-color', '');
            }
        });
    });

    $('.editarLivrobnt').on('click', function (e) {
        $('#Dadostitulo').val('');
        $('#Dadoseditora').val('');
        $('#Dadosano').val('');
        $('#Dadosedicao').val('');
        $('#Dadosgenero').val('');
        $('#Dadosautor').val('');
        $('.dadosLivro').attr('codigo', null);
        let Dados = {};
        Dados['codigo'] = $(this).attr('codigo');
        $.ajax({
            type: "POST",
            url: url + "/controllers/LivroController.php",
            data: { Dados: Dados, cmd: 'livroByCodigo' },
            beforeSend: function () {
                $('#Caregando').css("display", "block");
            },
            success: function (data) {
                livro = data[0];
                console.log(livro['titulo']);
                $('#Dadostitulo').val(livro.titulo);
                $('#Dadoseditora').val(livro['editora']);
                $('#Dadosano').val(livro['ano']);
                $('#Dadosedicao').val(livro['edicao']);
                $('#Dadosgenero').val(livro['genero']);
                $('#Dadosautor').val(livro['autor_codigo']);
                $('#dadosLivroLabel').text('Alterar livro');
                $('.dadosLivro').attr('id', 'alterarDadosLivro').attr('codigo', livro['codigo']).text('Alterar').on('click', function (e) {
                    alterarLivro();
                });;
                $('.dadosLivro').attr("disabled", false);
                $('#dadosLivro input, #dadosLivro select').each(function () {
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

$(document).on('keydown', '[ano]', function (e) {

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

function cadastrarLivro() {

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
            console.log(response);
            $("#dadosLivro .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

}

function alterarLivro() {

    let Dados = {};
    Dados['codigo'] = $('#alterarDadosLivro').attr('codigo');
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
        data: { Dados: Dados, cmd: 'alterar' },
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
    $('.removerLivroComfirmarBnt').attr('codigo', $(this).attr('codigo'));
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