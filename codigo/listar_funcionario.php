<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Lista  de Funcionários</h2>

    <table border="1">
        <tr>
            <td>N° do Funconário</td>
            <td>Nome</td>
            <td>CPF</td>
            <td>Email</td>
        </tr>

    <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM funcionario";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {
            $id_funcionario = $linha['id_funcionario'];
            $nome = $linha['nome'];
            $cpf = $linha['cpf'];
            $email = $linha['email'];

            echo "<tr>";
                echo "<td>$id_funcionario</td>";
                echo "<td>$nome</td>";
                echo "<td>$cpf</td>";
                echo "<td>$email</td>";
                echo "<td><a href='editar_funcionario.php?id_funcionario=$id_funcionario'>Editar</a></td>";
            echo "</tr>";
        }
    ?>
    
    </table> <br>
    <a href="principal.php">Voltar</a> <br> 
</body>
</html>
