<?php
include "conexao.php";
$id = $_GET['id'];

session_start();
$usuario = $_SESSION['usuario'];
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
}
include "cabecalho.php";
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Fornecedor</title>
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
        <h3>Atualização de fornecedor</h3>

        <form action="_atualizar_fornecedores.php" method="post" style="margin-top: 40px">
            <?php
            $sql = "SELECT * FROM fornecedor WHERE id_fornecedor = $id";
            $buscar = mysqli_query($conec,$sql);
            $array = mysqli_fetch_array($buscar);
                $id_fornecedor = $array['id_fornecedor'];
                $fornecedor = $array['fornecedor'];
                $cnpj = $array['cnpj'];
                $status = $array['status'];
            ?>
            <input type="hidden" name="id_fornecedor" value="<?PHP echo $id_fornecedor ?>">

            <div class="form-group">
                <label>Nome do fornecedor</label>
                <input type="text" class="form-control" name="fornecedor" autocomplete="off" value="<?PHP echo $fornecedor ?>">
            </div>
            <div class="form-group">
                <label>Código do cnpj</label>
                <input readonly type="number" class="form-control" name="cnpj" value="<?PHP echo $cnpj ?>">
            </div>

            <div class="form-group">
            <label>Status</label>
                <select class="form-control" name="status">
                    <option value="<?php echo $status?>"><?php echo $status?></option>
                    <option value="ativo">ativo</option>
                    <option value="inativo">inativo</option>
                </select>
            </div>
            <div style="text-align: right;">
                <a href="menu.php" role="button" class="btn btn-primary btn-sm">Voltar ao menu</a>
                <button type="submit" id="botao" class="btn btn-success btn-sm">Atualizar</button>
            </div>
        </form>
    </div>


</body>
<?php
include "rodape.php";
?>

</html>