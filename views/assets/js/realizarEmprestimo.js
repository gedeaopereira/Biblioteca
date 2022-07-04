$(document).ready(function () {

    $('#tabela_livros').DataTable({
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
                console.log(response);
                $('#Caregando').css("display", "none");
                $("#cpf_usuario").mask('000.000.000-00');
                if (response[0] == 0000) {
                    MensagemRetorno('Emprestimo', 'Emprestimo realizado com sucesso')
                    $("#cpf_usuario").val('');
                    selected = [];
                    $('#tabela_livros tr').removeClass("selected");
                } else {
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
function select(cod) {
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
}

