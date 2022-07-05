$(document).ready(function () {
    $('#buscarUsuario').submit(function (e) {
        e.preventDefault();
        listar();
    });

});

$(document).on('keydown', '[data-mask-for-cpf]', function (e) {

    $(this).mask('000.000.000-00');
});


function listar() {
    let cpf = $('#cpf').unmask().val();
    $.ajax({
        type: "POST",
        url: url + "/controllers/EmprestimoController.php",
        data: { cpf: cpf, cmd: 'listar' },
        beforeSend: function () {
            $('.listaEmprestimos').html('');
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            $('.listaEmprestimos').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    }).fail(function () {
        alert("error");
    });
    $('#cpf').mask('000.000.000-00');
}

function toggleLivros(id) {
    let el = document.getElementById(id);
    if (el.style.display == "none") el.style.display = "inline";
    else el.style.display = "none";
}

function registrarDevolucao(cod, cpf) {
    $.ajax({
        type: "POST",
        url: url + "/controllers/EmprestimoController.php",
        data: { codigo: cod, cpf: cpf, cmd: 'registrarDevolucao' },
        beforeSend: function () {
            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            emps = response['emps']
            error = response['error'];
            if (error[0] == 0000) {
                $('.listaEmprestimosDados').html('');

                emps.forEach(function (emp) {
                    let dataDevolucao = '';
                    let Devolver = '';
                    let Renovar = '';
                    let Situacao = '';
                    if (emp.dataDevolucao == null) {
                        dataDevolucao = 'Não devolvido';
                        Devolver = '<button class="btn btn-success" onclick="registrarDevolucao(' + emp.codigo + ', ' + emp.usuarioCpf + ')">Devolver</button>';
                        Renovar = '<button class="btn btn-success" onclick="renovar(' + emp.codigo + ', ' + emp.usuarioCpf + ')">Renovar</button>';
                    } else {
                        Situacao = 'Emprestado';
                        dataDevolucao = dataFormatada(emp.dataDevolucao);
                    }

                    if (emp.dataDevolucao != null) {
                        Situacao = 'Finalizado';
                    } else if (emp.dataExpiracao > new Date()) {
                        Situacao = 'Expirado';
                    } else {
                        Situacao = 'Emprestado';
                    }


                    livros = '';

                    emp.livros.forEach(function (livro) {
                        if (livro.edicao == null) {
                            livro.edicao = '';
                        }
                        livros += '<div class="card small">' +
                            '<div class="card-body">' +
                            '<div class="row">' +
                            '<div class="col">' +
                            '<strong>Código: </strong>' +
                            '<span>' + livro.codigo + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Titulo: </strong>' +
                            '<span>' + livro.titulo + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Edição: </strong>' +
                            '<span>' + livro.edicao + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Editora: </strong>' +
                            '<span>' + livro.editora + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Ano: </strong>' +
                            '<span>' + livro.ano + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Autor: </strong>' +
                            '<span>' + livro.autor + '</span>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                    });


                    $('.listaEmprestimosDados').append(' <li class="list-group-item">' +
                        '<div class="row">' +
                        '<p class="col">' + dataFormatada(emp.dataInicio) +
                        '</p><p class="col">' + dataFormatada(emp.dataExpiracao) +
                        '</p><p class= "col" > ' + dataDevolucao + '</p >' +
                        '<p class="col">' + Situacao + '</p><p class="col">' + emp.funcionarioNome + '</p>' +
                        '<div class="col">' + Devolver +
                        '</div>' +
                        '<div class="col">' + Renovar +
                        '</div>' +
                        '<div class="col">' +
                        '<button class="btn btn-primary" type="button" onclick="toggleLivros(' + "'livros" + emp.codigo + "')" + '">' +
                        '<i class="fa-solid fa-angle-down"></i>' +
                        '</button>' +
                        '</div>' +
                        '<div id="livros' + emp.codigo + '" style="display: none;">' +
                        livros +
                        ' </div>' +
                        '</div>' +
                        '</div>' +
                        '</li>');
                });
                $('#Caregando').css("display", "none");
                MensagemRetorno('Emprestimo', 'Livro Devolvido')
            } else {
                $('#Caregando').css("display", "none");
                MensagemRetorno('Emprestimo', error[2])
            }
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    }).fail(function () {
        alert("error");
    });
}

function renovar(cod, cpf) {
    $.ajax({
        type: "POST",
        url: url + "/controllers/EmprestimoController.php",
        data: { codigo: cod, cpf: cpf, cmd: 'renovar' },
        beforeSend: function () {

            $('#Caregando').css("display", "block");
        },
        success: function (response) {
            emps = response['emps']
            error = response['error'];
            if (error[0] == 0000) {
                $('.listaEmprestimosDados').html('');

                emps.forEach(function (emp) {
                    let dataDevolucao = '';
                    let Devolver = '';
                    let Renovar = '';
                    let Situacao = '';
                    if (emp.dataDevolucao == null) {
                        dataDevolucao = 'Não devolvido';
                        Devolver = '<button class="btn btn-success" onclick="registrarDevolucao(' + emp.codigo + ', ' + emp.usuarioCpf + ')">Devolver</button>';
                        Renovar = '<button class="btn btn-success" onclick="renovar(' + emp.codigo + ', ' + emp.usuarioCpf + ')">Renovar</button>';
                    } else {
                        Situacao = 'Emprestado';
                        dataDevolucao = dataFormatada(emp.dataDevolucao);
                    }

                    if (emp.dataDevolucao != null) {
                        Situacao = 'Finalizado';
                    } else if (emp.dataExpiracao > new Date()) {
                        Situacao = 'Expirado';
                    } else {
                        Situacao = 'Emprestado';
                    }


                    livros = '';

                    emp.livros.forEach(function (livro) {
                        if (livro.edicao == null) {
                            livro.edicao = '';
                        }
                        livros += '<div class="card small">' +
                            '<div class="card-body">' +
                            '<div class="row">' +
                            '<div class="col">' +
                            '<strong>Código: </strong>' +
                            '<span>' + livro.codigo + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Titulo: </strong>' +
                            '<span>' + livro.titulo + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Edição: </strong>' +
                            '<span>' + livro.edicao + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Editora: </strong>' +
                            '<span>' + livro.editora + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Ano: </strong>' +
                            '<span>' + livro.ano + '</span>' +
                            '</div>' +
                            '<div class="col">' +
                            '<strong>Autor: </strong>' +
                            '<span>' + livro.autor + '</span>' +
                            '</div>' +
                            '</div>' +
                            '</div>' +
                            '</div>'
                    });


                    $('.listaEmprestimosDados').append(' <li class="list-group-item">' +
                        '<div class="row">' +
                        '<p class="col">' + dataFormatada(emp.dataInicio) +
                        '</p><p class="col">' + dataFormatada(emp.dataExpiracao) +
                        '</p><p class= "col" > ' + dataDevolucao + '</p >' +
                        '<p class="col">' + Situacao + '</p><p class="col">' + emp.funcionarioNome + '</p>' +
                        '<div class="col">' + Devolver +
                        '</div>' +
                        '<div class="col">' + Renovar +
                        '</div>' +
                        '<div class="col">' +
                        '<button class="btn btn-primary" type="button" onclick="toggleLivros(' + "'livros" + emp.codigo + "')" + '">' +
                        '<i class="fa-solid fa-angle-down"></i>' +
                        '</button>' +
                        '</div>' +
                        '<div id="livros' + emp.codigo + '" style="display: none;">' +
                        livros +
                        ' </div>' +
                        '</div>' +
                        '</div>' +
                        '</li>');
                });
                $('#Caregando').css("display", "none");
                MensagemRetorno('Emprestimo', 'Renovação efetuada')
            } else {
                $('#Caregando').css("display", "none");
                MensagemRetorno('Emprestimo', error[2])
            }
        },
        error: function (request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    }).fail(function () {
        alert("error");
    });
}