<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Menu</title>
</head>
<body style="background-color:black;">
<?php
session_start();
$usuario = $_SESSION['usuario'];
//echo "<h2 style='color:white'>$usuario</h2>";
if(!isset($_SESSION['usuario'])){
    header('location:login.php');
}
include "cabecalho.php";
?>

<div class="container " style="margin-top:25px;">
    <div class="row">
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3 ">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-shopping-bag"></i> adicionar produto</h5>
                    <p class="card-text">adicione produtos novos em seu estoque</p>
                    <a href="criar_produto.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-tag"></i> lista de produtos</h5>
                    <p class="card-text">edite,liste exclua seus produtos</p>
                    <a href="listar_produto.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-book"></i> adicionar categoria</h5>
                    <p class="card-text">adicione novas categorias para seus produtos</p>
                    <a href="criar_categorias.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-bookmark"></i> lista de categorias</h5>
                    <p class="card-text">edite,liste exclua suas categorias cadastradas</p>
                    <a href="listar_categorias.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-industry"></i> adicionar fornecedores</h5>
                    <p class="card-text">adicione dovos fornecedores</p>
                    <a href="criar_fornecedores.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3d">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-key"></i> lista de fornecedores</h5>
                    <p class="card-text">edite,liste exclua fornecedores ja cadastrados</p>
                    <a href="listar_fornecedores.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-id-card-o"></i> cadastrar usuario</h5>
                    <p class="card-text">cadastrar novo usuario no sistema</p>
                    <a href="criar_usuario_interno.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6" style="margin-top:25px;">
            <div class="card border-info text-bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-check"></i> aprovar usuario</h5>
                    <p class="card-text">aprove usuarios que se cadastraram por meios externos</p>
                    <a href="listar_usuarios.php" class="btn btn-sm btn btn-info">executar</a>
                </div>
            </div>
        </div>
    </div>
</div>



 
<script src="https://kit.fontawesome.com/cae6919cdb.js"></script>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>   
</body>
<?php
include "rodape.php";
?>
</html>