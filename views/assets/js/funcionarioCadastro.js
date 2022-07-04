$(document).ready(function () {

    $('.cadastrarFuncionariobnt').on('click', function (e) {
        $('#dadosFuncionarioLabel').text('Cadastro de Funcionario');
        $('#DadosCpf').val('');
        $('#DadosNome').val('');
        $('#DadosSenha').val('');
        $('#DadosEndereco').val('');
        $('.dadosFuncionario').attr('cpf', null);
        $('.dadosFuncionario').attr('id', 'cadastrarDadosFuncionario').text('Cadastar').on('click', function (e) {
            cadastrarFuncionario();
        });;
        $('.dadosFuncionario').attr("disabled", true);
        $('#dadosFuncionario input, #dadosFuncionario select').each(function () {
            if ($(this).val() == '') {
                $(this).css('border-color', '');
            }
        });
    });

    $('.editarFuncionariobnt').on('click', function (e) {
        $('#DadosCpf').val('');
        $('#DadosNome').val('');
        $('#DadosSenha').val('');
        $('#DadosEndereco').val('');
        $('.dadosFuncionario').attr('cpf', null);
        let Dados = {};
        Dados['cpf'] = $(this).attr('cpf');
        $.ajax({
            type: "POST",
            url: url + "/controllers/FuncionarioController.php",
            data: { Dados: Dados, cmd: 'FuncionarioBycpf' },
            beforeSend: function () {
                $('#Caregando').css("display", "block");
            },
            success: function (data) {
                Funcionario = data[0];
                $('#DadosCpf').val(Funcionario['cpf']);
                $('#DadosNome').val(Funcionario['nome']);
                $('#DadosSenha').val(Funcionario['senha']);
                $('#DadosEndereco').val(Funcionario['endereco']);
                $('#dadosFuncionarioLabel').text('Alterar Funcionario');
                $('.dadosFuncionario').attr('id', 'alterarDadosFuncionario').attr('cpf', Funcionario['cpf']).text('Alterar').on('click', function (e) {
                    alterarFuncionario();
                });;
                $('.dadosFuncionario').attr("disabled", false);
                $('#dadosFuncionario input, #dadosFuncionario select').each(function () {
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

$('#dadosFuncionario input, #dadosFuncionario select').on("change blur keyup", function () {
    if ($(this).filter('[required]').val() == '') {
        $(this).css('border-color', '#dd0000');
    } else {
        $(this).css('border-color', '#198754');
    }
    var j = 0;
    $('#dadosFuncionario input[required], #dadosFuncionario select[required]').each(function () {
        if ($(this).val() == '') {
            j++
        }
    });
    if (j > 0) {
        $('.dadosFuncionario').attr("disabled", true);
    } else {
        $('.dadosFuncionario').removeAttr("disabled");
    }
})

function cadastrarFuncionario() {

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
        url: url + "/controllers/FuncionarioController.php",
        data: { Dados: Dados, cmd: 'cadastrar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            console.log(response);
            $("#dadosFuncionario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $("#DadosCpf").mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        }
    });

}

function alterarFuncionario() {

    let Dados = {};
    Dados['cpfOld'] = $('#alterarDadosFuncionario').attr('cpf');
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
        url: url + "/controllers/FuncionarioController.php",
        data: { Dados: Dados, cmd: 'alterar' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosFuncionario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $("#DadosCpf").mask('000.000.000-00');
            $('#Caregando').css("display", "none");
        }
    });

}

$('.removerFuncionariobnt').on('click', function (e) {
    $('.removerFuncionarioComfirmarBnt').attr('cpf', $(this).attr('cpf'));
    $('.tituloFuncionario').text($(this).attr('titulo'));
});

$('.removerFuncionarioComfirmarBnt').on('click', function (e) {

    let Dados = {};
    Dados['cpf'] = $(this).attr('cpf');
    $.ajax({
        type: "POST",
        url: url + "/controllers/FuncionarioController.php",
        data: { Dados: Dados, cmd: 'remover' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $("#dadosFuncionario .fechar").click();
            $('#conteudo').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {

            $('#Caregando').css("display", "none");
        }
    });

});