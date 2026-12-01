<?php
require_once "conexao.php";

$id_pet = $_GET['id_pet'];

$sql = "SELECT * FROM pet WHERE id_pet = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id_pet);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$pet = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pet</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar Pet</h1>

    <form action="salvar_edicao_pet.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id_pet" value="<?php echo $pet['id_pet']; ?>">

        Nome do Pet: <br>
        <input type="text" name="nome" value="<?php echo $pet['nome']; ?>"><br>

        Tutor do Pet: <br>

        <select name="id_tutor">

            <?php
            $sql = "SELECT * FROM tutor";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_execute($comando);

            $tutores = mysqli_stmt_get_result($comando);

            while ($tutor = mysqli_fetch_array($tutores)) {

                $id_tutor = $tutor['id_tutor'];
                $nome = $tutor['nome'];

                $selecionado = "";

                if ($id_tutor == $pet['id_tutor']) {
                    $selecionado = "selected";
                }

                echo "<option value='$id_tutor' $selecionado>$nome</option>";
            }
            ?>

        </select><br><br>

        Especie: <br>
        <input type="text" name="especie" value="<?php echo $pet['especie']; ?>"><br>

        Raça: <br>
        <input type="text" name="raca" value="<?php echo $pet['raca']; ?>"><br>

        Sexo biológico: <br>

        <?php
        $femea = "";
        $macho = "";

        if ($pet['sexo_biologico'] == "Fêmea") {
            $femea = "checked";
        } else {
            $macho = "checked";
        }
        ?>

        <input type="radio" name="sexo_biologico" value="Fêmea" <?php echo $femea; ?>>Fêmea <br>

        <input type="radio" name="sexo_biologico" value="Macho" <?php echo $macho; ?>>Macho <br>

        Idade: <br>
        <input type="text" name="idade" value="<?php echo $pet['idade']; ?>"><br>

        Foto atual: <br>
        <img src="fotos_pet/<?php echo $pet['foto']; ?>"> <br><br>

        Alterar foto: <br>
        <input type="file" name="foto"><br><br>

        Informações extras:<br>

        <?php
        $vacinado = "";
        $castrado = "";

        if ($pet['vacinado'] == "Sim") {
            $vacinado = "checked";
        }

        if ($pet['castrado'] == "Sim") {
            $castrado = "checked";
        }
        ?>

        <input type="checkbox" name="vacinado" value="sim" <?php echo $vacinado; ?>>Vacinado <br>

        <input type="checkbox" name="castrado" value="sim" <?php echo $castrado; ?>>Castrado <br><br>

        <input type="submit" value="Salvar">

    </form>

    <a href="listar_pet.php">Voltar</a>

</body>
</html>