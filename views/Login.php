<!DOCTYPE html>
<html lang="pt-br">
<?php require_once('include/header.php'); ?>

<body>
    <div class="container">
        <div class="row">
            <div class="col-6">
                <h2 id="title" >Login como Usuário</h2>
                <form id="Login">
                    <div class="form-group">
                    <i class="fa-solid fa-user"></i>
                        <label for="cpf">CPF</label>
                        <input type="text" class="form-control" id="cpf" placeholder="CPF" data-mask-for-cpf>
                    </div>
                    <div class="form-group">
                    <i class="fa-solid fa-lock"></i>
                        <label for="senha">Senha</label>
                        <input type="password" class="form-control" id="senha" placeholder="Senha">
                    </div>
                    <input type="hidden" id="login_como" value="usuario">
                    <button type="submit" id="Entrar" class="btn btn-success">Entrar</button>
                    <span id="Fail"></span>
                </form>
                <a href="#" onclick="trocarLogin()" id="link" >Logar como Funcionario</a>
            </div>
        </div>
    </div>
</body>

    <?php require_once('include/footer.php'); ?>