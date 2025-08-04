<?php
include 'conexao.php';
$id_fornecedor = $_POST ['id_fornecedor'];
$fornecedor = $_POST ['fornecedor'];
$cnpj = $_POST ['cnpj'];
$status = $_POST ['status'];

$sql = "UPDATE fornecedor SET
fornecedor = '$fornecedor', cnpj = '$cnpj', status = '$status'
WHERE id_fornecedor = $id_fornecedor";

mysqli_query($conec, $sql) or die("Erro na atualização! tente novamente.");
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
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
        <h4>fornecedor atualizado com sucesso<h4>
                <div style="text aling: center;">
                    <a href="listar_fornecedores.php" role="button" class="btn btn-info btn-sm">Voltar</a>
                </div>
    </div>


</body>
<?php
include "rodape.php";
?>

</html>
