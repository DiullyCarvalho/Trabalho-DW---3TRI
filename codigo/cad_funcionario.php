<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="salvar_funcionario.php" method="post" enctype="multipart/form-data">
        Nome do Funcionário: <br>
        <input type="text" name="nome"><br>

        CPF: <br>
        <input type="text" name="cpf"><br>

        E-mail: <br>
        <input type="text" name="email"><br>

        Senha: <br>
        <input type="text" name="senha"><br>

        <input type="submit" value="Criar conta">
    </form>
    <a href="principal.php">Voltar</a> <br> 
</body>
</html>
