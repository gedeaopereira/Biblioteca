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
                $('.main').html('');
                $('#Caregando').css("display", "block");
            },
            success: function (response) {
                $('.main').html(response);
                $('#Caregando').css("display", "none");
                if (response == false) {
                    $("#cpf_usuario").mask('000.000.000-00');
                    $("#Fail").html("Senha Incorreta ou Usuario Inexistente");
                    $("#Entrar").prop("disabled", false);
                    $('#Caregando').css("display", "none");

                } else if (response == true) {
                    location.replace('/Biblioteca');
                } else {
                    $("#cpf_usuario").mask('000.000.000-00');
                    $("#Fail").html("Ocorreu um erro no sistema, tente novamente");
                    $("#Entrar").prop("disabled", false);
                    $('#Caregando').css("display", "none");
                }
            },
            error: function () {
                $("#cpf_usuario").mask('000.000.000-00');
                $("#Fail").html("Ocorreu um erro no sistema, tente novamente");
                $("#Entrar").prop("disabled", false);
                $('#Caregando').css("display", "none");
            }
        });
    });


});

var selected = [];
function select(cod) {
    let id = 'row_' + cod;
    let el = document.getElementById(id);
    if (selected.includes(cod)) {
        selected = selected.filter(e => e !== cod);
        el.classList.remove('selected');
    } else {
        selected.push(cod);
        el.classList.add('selected');
    }
}

