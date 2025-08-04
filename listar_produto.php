<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css">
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

        /* Estilos principais da tabela */
        .table {
            width: 100%;
            border-collapse: collapse;
            /* Remover o espaço entre as células */
            margin-top: 20px;
            background-color: #343a40;
            /* Cor de fundo escura */
            color: white;
            border-radius: 8px;
            /* Bordas arredondadas */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Sombra para dar profundidade */
        }

        /* Estilos das células da tabela */
        .table th,
        .table td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #495057;
            /* Bordas suaves para as células */
        }

        /* Cor de fundo para as cabeçalhos */
        .table th {
            background-color: #0dcaf0;
            /* Cor de fundo clara para destacar os cabeçalhos */
            font-weight: bold;
        }

        /* Estilo de linhas alternadas */
        .table tr:nth-child(even) {
            background-color: #495057;
            /* Cor de fundo para linhas pares */
        }

        .table tr:nth-child(odd) {
            background-color: #212529;
            /* Cor de fundo para linhas ímpares */
        }

        /* Efeitos de hover nas linhas */
        .table tr:hover {
            background-color: #6c757d;
            /* Cor de fundo ao passar o mouse */
        }

        /* Estilo para os botões dentro da tabela */
        .table .btn {
            padding: 5px 10px;
            border-radius: 4px;
            text-align: center;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            /* Transição suave */
        }

        /* Botão de editar (Amarelo) */
        .table .btn-warning {
            background-color: #ffc107;
            color: white;
            border: none;
        }

        .table .btn-warning:hover {
            background-color: #e0a800;
            /* Cor ao passar o mouse */
        }

        /* Botão de excluir (Vermelho) */
        .table .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
        }

        .table .btn-danger:hover {
            background-color: #c82333;
            /* Cor ao passar o mouse */
        }

        div.dataTables_info {
            color: white !important;
            ;
        }

        div.dataTables_paginate {
            color: white !important;
        }

        .dataTables_paginate .paginate_button.current {
            background: white !important;
        }

        div.dataTables_length {
            color: white !important;

        }

        div.dataTables_filter {
            color: white !important;

        }

        thead {
            color: white !important;

        }

        div.dataTables_length select option {
            color: black !important;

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
    <div class="container box" style="margin-top: 40px">
        <h3>Lista de Produtos</h3> <!-- Correção do fechamento da tag h3 -->
        <br>
        <table class="table" id="table_id">
            <thead>
                <tr>
                    <th scope="col" style="background-color: #212529;
            color: white;">ID do Produto</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">N° do Produto</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">Nome do Produto</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">Categoria</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">Quantidade</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">Fornecedor</th>
                    <th scope="col" style="background-color: #212529;
                    color: white;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'conexao.php';
                $sql = "SELECT * FROM produto";
                $busca = mysqli_query($conec, $sql);

                while ($array = mysqli_fetch_array($busca)) {
                    $idproduto = $array['idproduto'];
                    $numproduto = $array['numproduto'];
                    $nomeproduto = $array['nomeproduto'];
                    $categoria = $array['categoria'];
                    $quantidade = $array['quantidade'];
                    $fornecedor = $array['fornecedor'];
                    ?>
                    <tr>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $idproduto; ?></td>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $numproduto; ?></td>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $nomeproduto; ?></td>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $categoria; ?></td>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $quantidade; ?></td>
                        <td style="background-color: #212529;
                    color: white;"><?php echo $fornecedor; ?></td>
                        <td style="background-color: #212529; color: white; width: 100px; ">
                            <a href=" editar_produto.php?id=<?php echo $idproduto ?>" class="">
                                <button type="button" class="btn btn-warning btn-sm">
                                    <i class="far fa-edit "></i></button>
                            </a>

                            <button type="button" onclick="excluir(<?php echo $idproduto ?>)" class="btn btn-danger btn-sm ">
                                <i class="far fa-trash-alt "></i>
                            </button>

                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        function excluir(id){
            var resposta = confirm("deseja remover esse registro?");
            if (resposta == true) {
                window.location.href = "excluir_produto.php?id="+ id; 
            }
        } 
    </script>



    <script src="css/cae6919cdb.js"></script>
    <script src="css/jquery-3.4.1.slim.min.js"></script>
    <script src="css/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function () {
            var table = $('#table_id').DataTable({
                "language": {
                    "lengthMenu": "Mostrando _MENU_ registro por pagina",
                    "zeroRecords": "Nada encontrado",
                    "info": "Mostrando _PAGES_ de _PAGES_",
                    "indoEmpty": "Nenhum registro encontrado",
                    "infoFiltered": "(filtrando de _MAX_ registros totais)",
                    "search": "Pesquisar:",
                    "paginate": {
                        "first": "Primeira",
                        "last": "Ultima",
                        "next": "Proxima",
                        "previous": "Anterior"
                    },

                }
            });
        });
    </script>



</body>
<?php
include "rodape.php";
?>
</html>