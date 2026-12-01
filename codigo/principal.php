<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <h1>Página Inicial</h1>
    <div class="principal">
    
    <div>
    <h3>Pesquisar</h3>
    <a href="pesquisar_agendamento.php"> Pesquisar</a>
    </div>
    

    <div>
        <h3>Serviço</h3>
        <a href="cad_servico.php"> Cadastro do Serviço</a>
        <a href="listar_servicos.php"> Listar serviços</a>
    </div>

    <div>
        <h3>Tutor</h3>
        <a href="cad_tutor.php"> Cadastro do Tutor</a>
        <a href="listar_tutor.php"> Listar tutor</a>
    </div>

    <div>
        <h3>Pet</h3>
        <a href="cad_pet.php"> Cadastro do Pet</a>
        <a href="listar_pet.php"> Listar pet</a>
    </div>

    <div>
        <h3>Agendamento</h3>
        <a href="cad_agendamento.php"> Cadastro do Agendamento</a>
        <a href="listar_agendamento.php"> Listar do Agendamento</a>
    </div>
    
    <div> 
        <h3>Funcionário</h3>
        <a href="listar_funcionario.php"> Listar funcionário</a>
    </div>

    </div>
    <a class="botaovoltar" href="destruir_sessao.php"> Sair </a> 

</body>
</html>