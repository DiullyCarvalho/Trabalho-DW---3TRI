<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Serviço</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="salvar_servico.php" method="post" enctype="multipart/form-data">


        Nome: <br>
        <input type="text" name="nome"><br>

        Descrição: <br>
        <input type="text" name="descricao"><br>

        Preço: <br>
        <input type="decimal" name="preco"><br>

        <input type="submit" value="Salvar">
    </form>
    <a href="principal.php">Voltar</a> <br> 
</body>
</html>