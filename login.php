<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Sistema de Gestão de Estoque</title>
</head>
<style>
    .box {
        background-color:#212529;
        border-radius: 15px;
        border: 1px solid ;
        padding: 30px;
        border-color:#0dcaf0 ;
        width: 400px;
        color:white
        
    }
    p{color:white;}
</style>

<body style="background-color:black;">
    <div class="container box" style="margin-top:60px">
        <div style="text-align: center">
            <img src="imagens/download.jpg" alt="logo" width="100%" height="auto">
            <h3>Controle de estoque</h3>
        </div>


        <form action="valida.php" method="post" style="margin-top:20px;">
            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input type="text" name="usuario" class="form-control" placeholder="Digite o usuário" required>
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control" placeholder="Senha" autocomplete="off" required>
            </div>
            <div>
                <input type="checkbox"> Lembrar usuário
            </div>

            <div style="text-align:center">
                <button style="width: 100%" class=" btn btn-info" type="submit">Entrar</button>
            </div>
        </form>
    </div>

    

    <div></div>

    
</body>
<div style="margin-top:20px;text-align: center;">
        <p>Não possuí cadastro? Clique <a href="criar_usuario_externo.php">aqui!</a></p>
        
    </div>
</html>