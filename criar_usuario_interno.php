<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuarios</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="css/bootstrap.min.js"></script>
    <style>
        #container {
            width: 500px;
        }

        .box {
            background-color: #212529;
            border-radius: 15px;
            border: 1px solid;
            padding: 30px;
            border-color: #0dcaf0;
            width: 400px;
            color: white
        }
    </style>

</head>

<body style="background-color:black;">
    <?php
    session_start();
    $usuario = $_SESSION['usuario'];
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.php');
    }
    include "cabecalho.php";
    ?>



    <div class="container box" style="margin-top: 60px" id="container">
        <h3>Cadastro de usuarios</h3>

        <form class="row g-1" action="_inserir_usuarios.php" method="post" style="margin-top: 40px">
            <div class="form-group">
                <label>Nome do usuario</label>
                <input type="text" class="form-control" name="nomeusuario" autocomplete="off">
            </div>
            <label>Senha</label>
            <div class="form-group col-sm-11">
                <input type="password" class="form-control " name="senha" id="txtsenha">
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-info btn-sm " id="olho"
                    style="--bs-btn-padding-y: .40rem; --bs-btn-padding-x: .50rem; --bs-btn-font-size: .99rem;">
                    <i class="far fa-eye "></i>
                </button>
            </div>
            <label>Confirmar Senha</label>
            <div class="form-group col-sm-11">
                <input type="password" class="form-control" name="confirma_senha" required oninput="validar_senha(this)" id="confirma_senha">
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-info btn-sm " id="olho2"
                    style="--bs-btn-padding-y: .40rem; --bs-btn-padding-x: .50rem; --bs-btn-font-size: .99rem;">
                    <i class="far fa-eye "></i>
                </button>
            </div>
            <div class="form-group">
                <label>permição</label>
                <select class="form-control" name="permicao">
                    <!-- isso devia ta no banco,mas como n mechemos com isso vai ficar aqui mesmo -->
                    <!-- lembrar de colocar os values em valores numericos em futuros projetos pra facilitar depois -->
                    <option value="normal">normal</option>
                    <option value="adm">adm</option>
                    <option value="operador">operador</option>
                </select>
            </div>
            <div style="text-align: right;">
                <a href="menu.php" role="button" class="btn btn-primary btn-sm">Voltar ao menu</a>
                <button type="submit" id="botao" class="btn btn-success btn-sm">Cadastrar</button>
            </div>
        </form>
    </div>


    <script>
        document.getElementById('olho').addEventListener('mousedown', function () {
            document.getElementById('txtsenha').type = 'text';
        });

        document.getElementById('olho').addEventListener('mouseup', function () {
            document.getElementById('txtsenha').type = 'password';
        });
        // Para que o password não fique exposto apos mover a imagem.
        document.getElementById('olho').addEventListener('mousemove', function () {
            document.getElementById('txtsenha').type = 'password';
        });


        
        document.getElementById('olho2').addEventListener('mousedown', function () {
            document.getElementById('confirma_senha').type = 'text';
        });

        document.getElementById('olho2').addEventListener('mouseup', function () {
            document.getElementById('confirma_senha').type = 'password';
        });
        document.getElementById('olho2').addEventListener('mousemove', function () {
            document.getElementById('confirma_senha').type = 'password';
        });
    </script>
    <script>
        function validar_senha(input) {
            if (input.value != document.getElementById('txtsenha').value) {
                input.setCustomValidity('Confirme a senha corretamente');
            }
            else {
                input.setCustomValidity('');
            }
        }
    </script>
    <script src="css/cae6919cdb.js"></script>

</body>
<?php
include "rodape.php";
?>

</html>