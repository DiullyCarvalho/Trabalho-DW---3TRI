<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Lista  dos Pets </h1>

    <table>
        <tr>
            <td class="cabecalho">N° dos Pets</td>
            <td class="cabecalho">Nome do Tutor</td>
            <td class="cabecalho">Nome</td>
            <td class="cabecalho">Idade</td>
            <td class="cabecalho">Especie</td>
            <td class="cabecalho">Raça</td>
            <td class="cabecalho">Sexo</td>
            <td class="cabecalho">Vacinado</td>
            <td class="cabecalho">Castrado</td>
        </tr>

    <?php
        require_once "conexao.php";
    
        $sql = "SELECT pet.*, tutor.nome AS nome_tutor
        FROM pet
        INNER JOIN tutor
        ON pet.id_tutor = tutor.id_tutor";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $id_pet = $linha['id_pet'];
            $nome_tutor = $linha['nome_tutor'];
            $nome = $linha['nome'];
            $idade = $linha['idade'];
            $especie = $linha['especie'];
            $raca = $linha['raca'];
            $sexo_biologico = $linha['sexo_biologico'];
            $vacinado = $linha['vacinado'];
            $castrado = $linha['castrado'];
            

            echo "<tr>";
                echo "<td>$id_pet</td>";
                echo "<td>$nome_tutor</td>";
                echo "<td>$nome</td>";
                echo "<td>$idade</td>";
                echo "<td>$especie</td>";
                echo "<td>$raca</td>";
                echo "<td>$sexo_biologico</td>";
                echo "<td>$vacinado</td>";
                echo "<td>$castrado</td>";

                echo "<td><a class='botaoeditar' href='editar_pet.php?id_pet=$id_pet'>Editar</a></td>";
            echo "</tr>";
        }
    ?>
    </table>
    <a class="botaovoltar" href="principal.php">Voltar</a> 
</body>
</html>
