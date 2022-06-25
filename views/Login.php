<!DOCTYPE html>
<html lang="pt-br">
<?php require_once('include/header.php'); ?>

<body>
    <div class="container">
        <div class="row">
            <div class="col-6">
                <form id="Login">
                    <div class="form-group">
                        <label for="cpf">CPF</label>
                        <input type="text" class="form-control" id="cpf" placeholder="CPF" data-mask-for-cpf>
                    </div>
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="senha" class="form-control" id="senha" placeholder="Senha">
                    </div>
                    <button type="submit" id="Entrar" class="btn btn-success">Entrar</button><span id="Fail"></span>

                </form>
            </div>
        </div>
    </div>

    <?php require_once('include/footer.php'); ?>