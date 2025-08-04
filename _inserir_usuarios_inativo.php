<?php
include 'conexao.php';

//receber valor dos atributos
$nomeusuario =  $_POST['nomeusuario'];
$senha = md5($_POST['senha']);

//query sql para inserir um registro
$sql = "insert into usuarios(usuario,senha,status)
values ('$nomeusuario','$senha','inativo')";

//envia sql para o banco
mysqli_query($conec,$sql)
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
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

    <div class="container box" style="margin-top: 60px" id="container">
        <h3>cadastro realizado com sucesso<h3>
            <h6>entre em contato com o responsavel pela aprovação</h6>
                <div style="text aling: center;">
                    <a href="login.php" role="button" class="btn btn-info btn-sm">Voltar</a>
                </div>
    </div>


</body>
<?php
include "rodape.php";
?>

</html>