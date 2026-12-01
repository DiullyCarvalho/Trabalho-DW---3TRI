<?php

require_once "conexao.php";

$id_tutor = $_GET['id_tutor'];

$sql = "SELECT id_tutor, nome, cpf, telefone, email, endereco FROM tutor WHERE id_tutor = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id_tutor);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$tutor = mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tutor</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Editar tutor</h1>

    <form action="salvar_edicao_tutor.php" method="post">

        <input type="hidden" name="id_tutor" value="<?php echo $tutor['id_tutor']; ?>">

        <p>Nome:</p>
        <input type="text" name="nome" value="<?php echo $tutor['nome']; ?>">
        

        <p>CPF:</p>
        <input type="text" name="cpf" value="<?php echo $tutor['cpf']; ?>">

        <p>Telefone:</p>
        <input type="text" name="telefone" value="<?php echo $tutor['telefone']; ?>">

        <p>Email:</p>
        <input type="text" name="email" value="<?php echo $tutor['email']; ?>">

        <p>Endereco:</p>
        <input type="text" name="endereco" value="<?php echo $tutor['endereco']; ?>">

        <input class="botaoacao" type="submit" value="Salvar alterações">

    </form>

    <a class="botaovoltar" href="listar_servicos.php">Voltar</a>

</body>

</html>
