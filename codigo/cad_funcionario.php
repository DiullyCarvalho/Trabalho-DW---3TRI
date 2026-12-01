<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastro Funcionário</h1>
    
    <form action="salvar_funcionario.php" method="post" enctype="multipart/form-data">
        <p>Nome do Funcionário:</p>
    <div>
        <input type="text" name="nome">
    </div>

        <p>CPF:</p>
    <div>    
        <input type="text" name="cpf">
    </div>

        <p>E-mail:</p>
    <div>
        <input type="text" name="email">
    </div>

        <p>Senha:</p>
    <div>
        <input type="text" name="senha">
    </div>

        <input class="botaoacao" type="submit" value="Criar conta">
    </form>
    <a class="botaovoltar" href="principal.php">Voltar</a> <br> 
</body>
</html>
