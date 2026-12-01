<?php
require_once "verificar_sessao.php";
require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Serviços</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Lista Serviços</h1>

    <table>
        <tr>
            <td class="cabecalho">N° Serviço</td>
            <td class="cabecalho">Nome</td>
            <td class="cabecalho">Descrição</td>
            <td class="cabecalho">Preço</td>
        </tr>

    <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM servicos";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $id_servicos = $linha['id_servicos'];
            $nome = $linha['nome'];
            $descricao = $linha['descricao'];
            $preco = $linha['preco'];

            echo "<tr>";
                echo "<td>$id_servicos</td>";
                echo "<td>$nome</td>";
                echo "<td>$descricao</td>";
                echo "<td>$preco</td>";
               echo "<td><a class='botaoeditar' href='editar_servico.php?id_servicos=$id_servicos'>Editar</a></td>";
            echo "</tr>";
        }
    ?>
    </table>
    <a class="botaovoltar" href="principal.php">Voltar</a>
</body>
</html>
