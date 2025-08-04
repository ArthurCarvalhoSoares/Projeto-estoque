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
    <title>Editar Produto</title>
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
        <h3>Atualização de Produtos</h3>

        <form action="_atualizar_produto.php" method="post" style="margin-top: 40px">
            <?php
            $sql = "SELECT * FROM produto WHERE idproduto = $id";
            $buscar = mysqli_query($conec,$sql);
            $array = mysqli_fetch_array($buscar);
                $idproduto = $array['idproduto'];
                $numproduto = $array['numproduto'];
                $nomeproduto = $array['nomeproduto'];
                $categoria = $array['categoria'];
                $quantidade = $array['quantidade'];
                $fornecedor = $array['fornecedor'];
            ?>
            <input type="hidden" name="id" value="<?PHP echo $idproduto ?>">

            <div class="form-group">
                <label>Nome do produto</label>
                <input type="text" class="form-control" name="nomeproduto" autocomplete="off" value="<?PHP echo $nomeproduto ?>">
            </div>
            <div class="form-group">
                <label>Código do produto</label>
                <input readonly type="number" class="form-control" name="numproduto" value="<?PHP echo $numproduto ?>">
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <select class="form-control" name="categoria">
                    <option value="<?PHP echo $categoria ?>"><?PHP echo $categoria ?></option>
                    <?php
                    include 'conexao.php';
                    $sql = "SELECT * FROM categoria order by categoria ASC";
                    $buscar = mysqli_query($conec, $sql);

                    while ($array = mysqli_fetch_array($buscar)) {
                        $id_categoria = $array['id_categoria'];
                        $nome_categoria = $array['categoria'];
                        ?>
                        <option><?php echo $nome_categoria ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Quantidade</label>
                <input readonly type="number" class="form-control" name="quantidade" autocomplete="off" value="<?PHP echo $quantidade ?>">
            </div>

            <div class="form-group">
                <label>Fornecedor</label>
                <select class="form-control" name="fornecedor">
                <option value="<?PHP echo $fornecedor ?>"><?PHP echo $fornecedor ?></option>
                    <?php
                    include 'conexao.php';

                    $sql = "SELECT * FROM fornecedor";
                    $buscar = mysqli_query($conec, $sql);

                    while ($array = mysqli_fetch_array($buscar)) {
                        $id_fornecedor = $array['id_fornecedor'];
                        $fornecedor = $array['fornecedor'];
                        ?>
                        <option><?php echo $fornecedor ?></option>
                    <?php } ?>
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