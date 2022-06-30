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
   });   
}
