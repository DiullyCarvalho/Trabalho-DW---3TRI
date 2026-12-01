<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro do Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastre um Pet</h1>
    <form action="salvar_pet.php" method="post" enctype="multipart/form-data">

        <p>Nome do Pet:</p> 
        <input type="text" name="nome"><br>

        <p>Nome do Tutor:</p>

        <select name="id_tutor">

        <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM tutor";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $tutores = mysqli_stmt_get_result($comando);

            while ($tutor = mysqli_fetch_array($tutores)) {
                $id_tutor= $tutor['id_tutor'];
                $nome = $tutor['nome'];
                echo "<option value='$id_tutor'>$nome</option>";
            }
        ?>
        </select> 

        <p>Espécie:</p>
        <div><input type="text" name="especie"></div>

        <p>Nome Raça:</p>
        <div><input type="text" name="raca"></div>

        <p>Sexo Biológico:</p>
        <input type="radio" name="sexo_biologico" value="Fêmea">Fêmea 
        <input type="radio" name="sexo_biologico" value="Macho">Macho 

        <p>Idade:</p>
        <div><input type="text" name="idade"></div>

        <p>Nome do Pet:</p>
        <div><input type="file" name="foto"></div>

        <p>Informações extras:</p>
        <input type="checkbox" name="vacinado" value="sim">Vacinado 
        <input type="checkbox" name="castrado" value="sim">Castrado 

        <input class="botaoacao" type="submit" value="Salvar">
    </form>
    <a class="botaovoltar" href="principal.php">Voltar</a> <br> 
</body>
</html>