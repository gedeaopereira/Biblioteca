$(document).ready(function () {

    $('.cadastrarUsuariobnt').on('click', function (e) {
        $('#dadosUsuarioLabel').text('Cadastro de Usuario');
        $('#DadosCpf').val('');
        $('#DadosNome').val('');
        $('#DadosSenha').val('');
        $('#DadosEndereco').val('');
        $('.dadosUsuario').attr('cpf', null);
        $('.dadosUsuario').attr('id', 'cadastrarDadosUsuario').text('Cadastar').on('click', function (e) {
            cadastrarUsuario();
        });;
        $('.dadosUsuario').attr("disabled", true);
        $('#dadosUsuario input, #dadosUsuario select').each(function () {
            if ($(this).val() == '') {
                $(this).css('border-color', '');
            }
        });
    });

    $('.editarUsuariobnt').on('click', function (e) {
        $('#DadosCpf').val('');
        $('#DadosNome').val('');
        $('#DadosSenha').val('');
        $('#DadosEndereco').val('');
        $('.dadosUsuario').attr('cpf', null);
        let Dados = {};
        Dados['cpf'] = $(this).attr('cpf');
        $.ajax({
            type: "POST",
            url: url + "/controllers/UsuarioController.php",
            data: { Dados: Dados, cmd: 'UsuarioBycpf' },
            beforeSend: function () {
                $('#Caregando').css("display", "block");
            },
            success: function (data) {
                Usuario = data[0];
                $('#DadosCpf').val(Usuario['cpf']);
                $('#DadosNome').val(Usuario['nome']);
                $('#DadosSenha').val(Usuario['senha']);
                $('#DadosEndereco').val(Usuario['endereco']);
                $('#dadosUsuarioLabel').text('Alterar Usuario');
                $('.dadosUsuario').attr('id', 'alterarDadosUsuario').attr('cpf', Usuario['cpf']).text('Alterar').on('click', function (e) {
                    alterarUsuario();
                });;
                $('.dadosUsuario').attr("disabled", false);
                $('#dadosUsuario input, #dadosUsuario select').each(function () {
                    if ($(this).val() == '') {
                        $(this).css('border-color', '');
                    }
                });
                $("#DadosCpf").mask('000.000.000-00');
                $('#Caregando').css("display", "none");
            },
            error: function (request, jqXHR, textStatus, errorThrown) {
                $("#DadosCpf").mask('000.000.000-00');
                $('#Caregando').css("display", "none");
            }
        });
    });

});

$('#dadosUsuario input, #dadosUsuario select').on("change blur keyup", function () {
    if ($(this).filter('[required]').val() == '') {
        $(this).css('border-color', '#dd0000');
    } else {
        $(this).css('border-color', '#198754');
    }
    var j = 0;
    $('#dadosUsuario input[required], #dadosUsuario select[required]').each(function () {
        if ($(this).val() == '') {
            j++
        }
    });
    if (j > 0) {
        $('.dadosUsuario').attr("disabled", true);
    } else {
        $('.dadosUsuario').removeAttr("disabled");
    }
})

function cadastrarUsuario() {

    let Dados = {};
    if ($('#DadosCpf').val() != '') {
        Dados['cpf'] = $('#DadosCpf').unmask().val();
    }
    if ($('#DadosNome').val() != '') {
        Dados['nome'] = $('#DadosNome').val();
    }
    if ($('#DadosSenha').val() != '') {
        Dados['senha'] = $('#DadosSenha').val();
    }
    if ($('#DadosEndereco').val() != '') {
        Dados['endereco'] = $('#DadosEndereco').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/UsuarioController.php",
        data: { Dados: Dados, cmd: 'cadastrar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            console.log(response);
            $("#dadosUsuario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $("#DadosCpf").mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        }
    });

}

function alterarUsuario() {

    let Dados = {};
    Dados['cpfOld'] = $('#alterarDadosUsuario').attr('cpf');
    if ($('#DadosCpf').val() != '') {
        Dados['cpf'] = $('#DadosCpf').unmask().val();
    }
    if ($('#DadosNome').val() != '') {
        Dados['nome'] = $('#DadosNome').val();
    }
    if ($('#DadosSenha').val() != '') {
        Dados['senha'] = $('#DadosSenha').val();
    }
    if ($('#DadosEndereco').val() != '') {
        Dados['endereco'] = $('#DadosEndereco').val();
    }
    $.ajax({
        type: "POST",
        url: url + "/controllers/UsuarioController.php",
        data: { Dados: Dados, cmd: 'alterar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosUsuario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $("#DadosCpf").mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        }
    });

}

$('.removerUsuariobnt').on('click', function (e) {
    $('.removerUsuarioComfirmarBnt').attr('cpf', $(this).attr('cpf'));
    $('.tituloUsuario').text($(this).attr('titulo'));
});

$('.removerUsuarioComfirmarBnt').on('click', function (e) {

    let Dados = {};
    Dados['cpf'] = $(this).attr('cpf');
    $.ajax({
        type: "POST",
        url: url + "/controllers/UsuarioController.php",
        data: { Dados: Dados, cmd: 'remover' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosUsuario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

});