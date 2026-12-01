<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Tutor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastre um tutor</h1>
    <form action="salvar_tutor.php" method="post" enctype="multipart/form-data">
      
        <p>Nome do Tutor:</p>
    <div>
        <input type="text" name="nome"><br>
    </div>
    
        <p>CPF:</p>
    <div>
        <input type="text" name="cpf"><br>
    </div>
    
        <p>Telefone:</p>
    <div>
        <input type="text" name="telefone"><br>
    </div>
    
        <p>E-mail:</p>
    <div>
        <input type="email" name="email"><br>
    </div>

        <p>Endereço:</p>
    <div>
        <input type="text" name="endereco"><br>
    </div>

        <input class="botaoacao" type="submit" value="Cadastrar">
    </form>
    <a class="botaovoltar" href="principal.php">Voltar</a> <br> 
</body>
</html>
