<?php

require_once "conexao.php";

$id_funcionario = $_GET['id_funcionario'];

$sql = "SELECT id_funcionario, nome, cpf, email FROM funcionario WHERE id_funcionario = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id_funcionario);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$funcionario = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Funcionario</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar funcionario</h1>

    <form action="salvar_edicao_funcionario.php" method="post">

        <input type="hidden" name="id_funcionario" value="<?php echo $funcionario['id_funcionario']; ?>">

        <p>Nome do funcionário:</p>
        <input type="text" name="nome" value="<?php echo $funcionario['nome']; ?>">
       

        <p>CPF:</p>      
        <input type="text" name="cpf" value="<?php echo $funcionario['cpf']; ?>">
        

        <p>E-mail</p>
        
        <input type="text" name="email" value="<?php echo $funcionario['email']; ?>">
        

        <input class="botaoacao" type="submit" value="Salvar alterações">

    </form>


    <a class="botaovoltar" href="listar_funcionario.php">Voltar</a>

</body>

</html>
