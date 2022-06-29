var url = '/Biblioteca/';
$(document).ready(function() {
    var url = '/Biblioteca/';
    $(document).on('show.bs.modal', '.modal', function() {
        const zIndex = 1040 + 10 * $('.modal:visible').length;
        $(this).css('z-index', zIndex);
        setTimeout(() => $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack'));
    });

    
   
    $("#Login").submit(function(e) {
        e.preventDefault();
        if(document.getElementById('login_como').value=='usuario') cmd = "login_usuario";
        if(document.getElementById('login_como').value=='funcionario') cmd = "login_funcionario";
        Login();
    });

    $("#logout").click(function() {
        cmd = "logout";
        Logout();
    });

    $("#Tabela_Fipe").click(function() {
        cmd = "Tabela_Fipe";
        Navegacao();
    });
});



// $(document).on('keydown', '[data-mask-for-cpf]', function(e) {

//     var digit = e.key.replace(/\D/g, '');

//     var value = $(this).val().replace(/\D/g, '');

//     var size = value.concat(digit).length;

//     $(this).mask('000.000.000-00');
// });

function Login() {
    let cpf = $("#cpf").val();
    let senha = $("#senha").val();
    
    $.ajax({
        type: "POST",
        url: url + "/controllers/Login.php",
        data: {
            cpf: cpf,
            senha: senha,
            cmd: cmd
        },

        beforeSend: function() {
            $("#Entrar").prop("disabled", true);
            $('#Caregando').css("display", "block");
        },
        success: function(response) {
            console.log(response);
            if (response == false) {
                $("#Fail").html("Senha Incorreta ou Usuario Inexistente");
                $("#Entrar").prop("disabled", false);
                $('#Caregando').css("display", "none");

            } else if (response == true) {
                location.replace('/Biblioteca');
            } else {
                $("#Fail").html("Ocorreu um erro no sistema, tente novamente");
                $("#Entrar").prop("disabled", false);
                $('#Caregando').css("display", "none");
            }
        },
        error: function() {
            $("#Fail").html("Ocorreu um erro no sistema, tente novamente");
            $("#Entrar").prop("disabled", false);
            $('#Caregando').css("display", "none");
        }
    });
}

function trocarLogin() {
    
    if(document.getElementById('login_como').value == 'usuario') {
        document.getElementById('login_como').value = 'funcionario';
        document.getElementById('title').textContent = 'Logar como Funcionario';
        document.getElementById('link').textContent = 'Logar como Usuário';

    } else {
        document.getElementById('login_como').value = 'usuario';
        document.getElementById('title').textContent = 'Logar como Usuário';
        document.getElementById('link').textContent = 'Logar como Funcionário';

    }   
}

function Logout() {
    $.ajax({
        type: "POST",
        url: url + "/controllers/Login.php",
        data: {
            cmd: cmd,
        },
        beforeSend: function() {
            $("#logout").prop("disabled", true);
            $('#Caregando').css("display", "block");
        },
        success: function(response) {
            location.replace('/Biblioteca');
            $("#logout").prop("disabled", false);
            $('#Caregando').css("display", "none");
        },
        error: function(request, jqXHR, textStatus, errorThrown) {
            $("#logout").prop("disabled", false);
            $('#Caregando').css("display", "none");
        }
    });
}

function Navegacao(cmd) {
    $.ajax({
        type: "POST",
        url: url + "/controllers/Login.php",
        data: {
            cmd: cmd,
        },
        beforeSend: function() {
            $('#Caregando').css("display", "block");
        },
        success: function(data) {
            $("#conteudo").html(data);
            $('#Caregando').css("display", "none");
        },
        error: function(request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    });
}

function MensagemRetorno(Titulo, Texto) {
    $("#MensagemRetornoTitulo").html(Titulo);
    $("#MensagemRetornoTexto").html(Texto);
    $("#MensagemRetornoBnt").click();
}

function normalise(term) {
    // Simplifies diacritic characters, accents, and casing
    return term.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

function openCatalogoLivros() {
    let c_url = url + "views/livro/Lista.php";
    $("main").load(c_url);
}