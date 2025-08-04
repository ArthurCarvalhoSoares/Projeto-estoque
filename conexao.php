<?php
$host="127.0.0.1"; //ip do host
$port=3306;  //porta do SQL
$user="root"; //usuario do banco
$password=""; //senha do banco
$dbname="estoque22024"; //nome do banco
$conec = mysqli_connect($host,$user,$password,$dbname,$port) or die (mysqli_error());
    // verificando o estado na conexão
    if (!$conec) {
        echo("falha na conexão");
        $conectou = 0;
    }

    else {   
        $conectou = 1;
    }
?>

