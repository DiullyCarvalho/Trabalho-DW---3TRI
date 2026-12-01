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
    <form action="salvar_pet.php" method="post" enctype="multipart/form-data">

        Nome do Pet: <br>
        <input type="text" name="nome"><br>

        Tutor do Pet: <br>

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
        </select> <br><br>

        Especie: <br>
        <input type="text" name="especie"><br>

        Raça: <br>
        <input type="text" name="raca"><br>

        Sexo biológico: <br>
        <input type="radio" name="sexo_biologico" value="Fêmea">Fêmea <br>
        <input type="radio" name="sexo_biologico" value="Macho">Macho <br>

        Idade: <br>
        <input type="text" name="idade"><br>

        Foto: <br>
        <input type="file" name="foto"><br><br>

        Informações extras:<br>
        <input type="checkbox" name="vacinado" value="sim">Vacinado <br>
        <input type="checkbox" name="castrado" value="sim">Castrado <br><br>

        <input type="submit" value="Salvar">
    </form>
    <a href="principal.php">Voltar</a> <br> 
</body>
</html>