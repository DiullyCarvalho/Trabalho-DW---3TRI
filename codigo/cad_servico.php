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
    <h1>Cadastre um Serviço</h1>
    <form action="salvar_servico.php" method="post" enctype="multipart/form-data">


        <p>Nome do serviço:</p>
    <div>
        <input type="text" name="nome">
    </div>
        
        <p>Descrição:</p>
    <div>
        <input type="textarea" name="descricao">
    </div>

        <p>Preço:</p>
    <div>
        <input type="decimal" name="preco">
    </div>

        <input class="botaoacao" type="submit" value="Salvar">
    </form>
    <a class="botaovoltar" href="principal.php">Voltar</a> 
</body>
</html>