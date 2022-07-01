$(document).ready(function() {       
   $('#buscarUsuario').submit(function(e) {
       e.preventDefault();
       listar();
   });
});


function listar() {
    let cpf = $('#cpf').val();
    $.ajax({
       type: "POST",
       url: url + "/controllers/EmprestimoController.php",
       data: {cpf: cpf, cmd: 'listar'},
       beforeSend: function() {
           $('.listaEmprestimos').html('');
           $('#Caregando').css("display", "block");
       },
       success: function(response) {
           $('.listaEmprestimos').html(response);
           $('#Caregando').css("display", "none");
       },
       error: function(request, jqXHR, textStatus, errorThrown) {
           $('#Caregando').css("display", "none");
       }
   })  .fail(function() {
    alert( "error" );
  });   
}


function toggleLivros(id) {
    console.log(id);
    let el = document.getElementById(id);
    if(el.style.display=="none") el.style.display="inline"; 
    else el.style.display="none"; 
}

function registrarDevolucao(cod, cpf){
    $.ajax({
        type: "POST",
        url: url + "/controllers/EmprestimoController.php",
        data: {codigo: cod, cpf: cpf, cmd: 'registrarDevolucao'},
        beforeSend: function() {
            $('.listaEmprestimos').html('');
            $('#Caregando').css("display", "block");
        },
        success: function(response) {
            $('.listaEmprestimos').html(response);
            $('#Caregando').css("display", "none");
        },
        error: function(request, jqXHR, textStatus, errorThrown) {
            $('#Caregando').css("display", "none");
        }
    })  .fail(function() {
     alert( "error" );
    });   
}