<?php
include 'conexao.php';

//receber valor dos atributos
$numproduto =  $_POST['numproduto'];
$nomeproduto = $_POST['nomeproduto'];
$categoria = $_POST['categoria'];
$quantidade = $_POST['quantidade'];
$fornecedor = $_POST['fornecedor'];

//query sql para inserir um registro
$sql = "insert into produto(numproduto,nomeproduto,categoria,quantidade,fornecedor)
values ('$numproduto','$nomeproduto','$categoria','$quantidade','$fornecedor')";

//envia sql para o banco
mysqli_query($conec,$sql)
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserir</title>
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
        <h4>produto inserido com sucesso<h4>
                <div style="text aling: center;">
                    <a href="menu.php" role="button" class="btn btn-info btn-sm">Voltar</a>
                </div>
    </div>


</body>
<?php
include "rodape.php";
?>

</html>
