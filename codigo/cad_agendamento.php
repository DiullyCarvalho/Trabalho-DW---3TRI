<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro do Agendamento</title>
</head>
<body>
    <h1>Cadastre um Agendamento</h1>

    <form action="salvar_agendamento.php" method="post" enctype="multipart/form-data">
        <p>Data:</p>
    <div> 
        <input type="date" name="data">
    </div>

       <p>Horário:</p>
    <div>
        <input type="time" name="horario">
    </div>

        <p>Status:</p>
    <div>    
        <input type="text" name="status">
    </div>

       <p> Nome do Pet: </p>

        <select name="id_pet">

        <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM pet";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $pets = mysqli_stmt_get_result($comando);

            while ($pet = mysqli_fetch_array($pets)) {
                $id_pet= $pet['id_pet'];
                $nome = $pet['nome'];
                echo "<option value='$id_pet'>$nome</option>";
            }
        ?>
        </select> 


        <p>Nome do Funcionário:</p> 

        <select name="id_funcionario">

        <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM funcionario";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $funcionarios = mysqli_stmt_get_result($comando);

            while ($funcionario = mysqli_fetch_array($funcionarios)) {
                $id_funcionario= $funcionario['id_funcionario'];
                $nome = $funcionario['nome'];
                echo "<option value='$id_funcionario'>$nome</option>";
            }
        ?>
        </select> 

        <p>Serviços:</p> 

        <select name="id_servicos">

        <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM servicos";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $servico = mysqli_stmt_get_result($comando);

            while ($servicos = mysqli_fetch_array($servico)) {
                $id_servicos= $servicos['id_servicos'];
                $nome = $servicos['nome'];
                echo "<option value='$id_servicos'>$nome</option>";
            }
        ?>
        </select>

        <input class="botaoacao" type="submit" value="Salvar">
    </form>
    <a class="botaovoltar" href="principal.php">Voltar</a>
</body>
</html>