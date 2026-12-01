<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pet Shop</h1>
    <p>Sistema de Gerenciamento</p>

    <h2>Login</h2>

<form action="verificar_login.php" method="post" enctype="multipart/form-data">
    <div>
        <p>E-mail:</p>
          <input type="text" name="email"> 
    </div>
    <div>
        <p>Senha:</p> 
            <input type="text" name="senha"> 
    </div>

            <input id="botaologar" type="submit" value="Logar">
</form>
    <a class="botaoacao" href="cad_funcionario.php">Não tenho cadastro.</a>
</body>
</html>
