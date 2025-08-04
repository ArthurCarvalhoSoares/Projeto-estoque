<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestao de estoque</title>
    <link rel="stylesheet" href="css/bootstrap2.min.css">
</head>
<body>
<?php
//session_start();
$usuario = $_SESSION['usuario'];
$permissao = $_SESSION['permissao'];

$agora = new DateTime(); //pega o momento atual
?>    
<header class="p-3 bg-dark text-white " style="border-bottom: 1px solid #0dcaf0;">
    <div class="d-flex flex-row-reverse bd-highlight">
        <a href="logoff.php" style="padding-left: 10px ">
            <button type=button class="btn btn-danger">logoff</button>
        </a>
        <button type=button class="btn btn-success"><?php echo $agora->format('d/m/Y H:i'); ?></button>
        <a      href="menu.php" class="me-auto">
        <button type=button class="btn btn-info me-auto"  ><?php echo ("Usuario: " . $usuario) ?></button>
</a>
    </div>
</header>
</body>
</html>