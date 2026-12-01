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
    <form action="salvar_tutor.php" method="post" enctype="multipart/form-data">
      
        Nome do Tutor: <br>
        <input type="text" name="nome"><br>

        CPF: <br>
        <input type="text" name="cpf"><br>

        Telefone: <br>
        <input type="text" name="telefone"><br>

        Email: <br>
        <input type="email" name="email"><br>

        Endereço: <br>
        <input type="text" name="endereco"><br>

        <input type="submit" value="Cadastrar">
    </form>
    <a href="principal.php">Voltar</a> <br> 
</body>
</html>
