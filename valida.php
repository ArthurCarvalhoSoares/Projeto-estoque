<?php
$usuario = $_POST['usuario'];
$senha = md5($_POST ['senha']);

session_start(); //iniciar sessão
$conectou = 0;
include 'conexao.php';

    if ($conectou) {
        $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' and senha = '$senha' and status = 'ativo'";
        $busca = mysqli_query($conec,$sql);
        $total = mysqli_num_rows($busca);
        if ($total > 0) { 
            $dados = mysqli_fetch_array($busca);
            if ($dados){
                $_SESSION['usuario'] = $dados['usuario'];
                $_SESSION['permissao'] = $dados['permissao'];
            header("location: menu.php");
            }
        }
        else{
            echo("<script>alert('erro no usuario ou senha');</script>");
            echo "<meta HTTP-EQUIV='Refresh'CONTENT='0;URL=http://localhost/estoque/login.php'>";
        }
    }
?>