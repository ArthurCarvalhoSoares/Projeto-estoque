<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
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
        <h3>Cadastro de Produtos</h3>

        <form action="_inserir_produto.php" method="post" style="margin-top: 40px">
            <div class="form-group">
                <label>Nome do produto</label>
                <input type="text" class="form-control" name="nomeproduto"
                    autocomplete="off">
            </div>
            <div class="form-group">
                <label>Código do produto</label>
                <input type="number" class="form-control" name="numproduto">
            </div>
            
                <div class="form-group">
                    <label>Categoria</label>
                    <select class="form-control" name="categoria">
                        <?php 
                        include 'conexao.php';
                        $sql = "SELECT * FROM categoria order by categoria ASC";
                        $buscar = mysqli_query($conec,$sql);

                    while ($array = mysqli_fetch_array($buscar)) {
                        $id_categoria = $array['id_categoria'];
                        $nome_categoria = $array['categoria'];
                    ?>
                    <option><?php echo $nome_categoria ?></option>
                    <?php  } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Quantidade</label>
                <input type="number" class="form-control" name="quantidade"
                    autocomplete="off">
            </div>

            <div class="form-group">
                <label>Fornecedor</label>
                <select class="form-control" name="fornecedor">
                    <?php 
                    include 'conexao.php';

                    $sql = "SELECT * FROM fornecedor";
                    $buscar = mysqli_query($conec,$sql);

                    while ($array = mysqli_fetch_array($buscar)) {
                        $id_fornecedor = $array['id_fornecedor'];
                        $fornecedor = $array['fornecedor'];
                    ?>
                    <option><?php echo $fornecedor ?></option>
                    <?php  } ?>
                </select>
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
