<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Tutor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Lista  de Tutor</h1>

    <table>
        <tr>
            <td class="cabecalho">N° do Tutor</td>
            <td class="cabecalho">Nome</td>
            <td class="cabecalho">CPF</td>
            <td class="cabecalho">Telefone</td>
            <td class="cabecalho">Email</td>
            <td class="cabecalho">Endereço</td>
        </tr>

    <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM tutor";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $id_tutor = $linha['id_tutor'];
            $nome = $linha['nome'];
            $cpf = $linha['cpf'];
            $telefone = $linha['telefone'];
            $email = $linha['email'];
            $endereco = $linha['endereco'];

            echo "<tr>";
                echo "<td>$id_tutor</td>";
                echo "<td>$nome</td>";
                echo "<td>$cpf</td>";
                echo "<td>$telefone</td>";
                echo "<td>$email</td>";
                echo "<td>$endereco</td>";

                echo "<td><a class='botaoeditar' href='editar_tutor.php?id_tutor=$id_tutor'>Editar</a></td>";
            echo "</tr>";
        }
    ?>
    </table>
    <a class="botaovoltar" href="principal.php">Voltar</a> 
</body>
</html>
