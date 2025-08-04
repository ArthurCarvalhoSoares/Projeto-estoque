<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Fornecedores</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="css/bootstrap.min.js"></script>
    <style>
    #container {
        width: 500px;
    }

    .box {
        background-color:#212529;
        border-radius: 15px;
        border: 1px solid ;
        padding: 30px;
        border-color:#0dcaf0 ;
        width: 400px;
        color:white
        
    }
    
    </style>

</head>

<body style="background-color:black;">
<?php 
session_start();
$usuario = $_SESSION['usuario'];
if(!isset($_SESSION['usuario'])){
    header('Location: index.php');
}
include "cabecalho.php";
?>

<div class="container box" style="margin-top: 60px" id="container">
        <h3>Cadastro de fornecedor</h3>

        <form action="_inserir_fornecedores.php" method="post" style="margin-top: 40px">
            <div class="form-group">
                <label>Nome do fornecedor</label>
                <input type="text" class="form-control" name="nomefornecedor"
                    autocomplete="off">
            </div>
            <div class="form-group">
                <label>Cnpj</label>
                <input type="number" class="form-control" name="cnpj">
            </div>
            <div style="text-align: right;">
                <a href="menu.php" role="button" class="btn btn-primary btn-sm">Voltar ao menu</a>
                <button type="submit" id="botao" class="btn btn-success btn-sm">Cadastrar</button>
            </div>
        </form>
    </div>


</body>
<?php
include "rodape.php";
?>
</html>
