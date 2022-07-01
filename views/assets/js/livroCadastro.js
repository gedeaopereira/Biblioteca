$(document).ready(function () {

    $('#cadastrarLivrobnt').on('click', function (e) {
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
                $(this).css('border-color', '#198754');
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
                $(this).css('border-color', '#198754');
            }
        });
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




});
