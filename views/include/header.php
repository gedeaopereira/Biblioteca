<!DOCTYPE html>
<html lang="pt-br">

<?php $Titulo = $_COOKIE['titulo']; ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    <link rel="stylesheet" href="/Biblioteca/views/assets/css/main.css" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
  
    <title><?php echo $Titulo ?></title>
</head>

<body>
    <span id="Caregando">
        <img src="/Biblioteca/views/assets/img/Loading.gif" alt="" />
    </span>
    <!-- Button trigger modal -->
    <button id="MensagemRetornoBnt" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#MensagemRetorno" hidden>
    </button>

    <!-- Modal -->
    <div class="modal fade" id="MensagemRetorno" tabindex="-1" aria-labelledby="MensagemRetornoTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="MensagemRetornoTitulo">Titulo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="MensagemRetornoTexto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>