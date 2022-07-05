var tabeladelivros;
$(document).ready(function () {

    tabeladelivros = $('#tabela_livros').DataTable({
        "language": {
            "sUrl": "//cdn.datatables.net/plug-ins/1.12.1/i18n/pt-BR.json"
        }
    });


    selected = [];

    $('#realizarEmprestimo').submit(function (e) {
        e.preventDefault();
        let cpf_usuario = $("#cpf_usuario").unmask().val();
        let cmd = 'realizarEmprestimo';
        $.ajax({
            type: "POST",
            url: url + "/controllers/RealizarEmprestimoController.php",
            data: {
                cpf_usuario: cpf_usuario,
                selected: selected,
                cmd: cmd
            },
            beforeSend: function () {
                $('#Caregando').css("display", "block");
            },
            success: function (response) {

                livros = response['livros']
                response = response['Emp'];

                $("#cpf_usuario").mask('000.000.000-00');
                if (response[0] == 0000) {
                    MensagemRetorno('Emprestimo', 'Emprestimo realizado com sucesso')
                    $("#cpf_usuario").val('');
                    selected = [];
                    $('#tabela_livros tr').removeClass("selected");
                    $('.livrosSelecionados').html('');

                    tabeladelivros.clear().destroy();

                    livros.forEach(function (livro) {
                        console.log(livro);
                        $('.livrosDisponiveis').append('<tr onclick="select(' + livro.codigo + ')" id="row_' + livro.codigo + '"><td class="codigo">' + livro.codigo + '</td><td class="titulo">' + livro.titulo + '</td><td> ' + livro.editora + '</td><td> ' + livro.ano + '</td><td> ' + livro.edicao + '</td><td> ' + livro.genero + '</td><td> ' + livro.autor + '</td></tr>')
                    });


                    tabeladelivros = $('#tabela_livros').DataTable({
                        "language": {
                            "sUrl": "//cdn.datatables.net/plug-ins/1.12.1/i18n/pt-BR.json"
                        }
                    });


                    $('#Caregando').css("display", "none");
                } else {
                    $('#Caregando').css("display", "none");
                    MensagemRetorno('Emprestimo', response[2])
                }

            },
            error: function () {
                $("#cpf_usuario").mask('000.000.000-00');
                $('#Caregando').css("display", "none");
            }
        });
    });


});

var selected = [];
function select(cod, nome = null) {
    console.log();
    let id = 'row_' + cod;
    let el = document.getElementById(id);
    if (selected.includes(cod)) {
        selected = selected.filter(e => e !== cod);
        el.classList.remove('selected');
    } else {
        selected.push(cod);
        el.classList.add('selected');
    }
    if (selected.length == 0) {
        $('#Buscar').attr("disabled", true);
    } else {
        $('#Buscar').removeAttr("disabled");
    }
    selected.sort();
    $('.livrosSelecionados').html('');
    $('.selected').each(function () {
        $('.livrosSelecionados').append('<tr><td>' + $(this).find('.codigo').text() + '</td><td> ' + $(this).find('.titulo').text() + '</td></tr>')
    });

}
