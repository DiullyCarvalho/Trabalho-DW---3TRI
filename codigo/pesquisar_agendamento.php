<?php
require_once "verificar_sessao.php";

if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Agendamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="titulo">Pesquisar agendamentos</h1>
    <form class="formpesquisa" action="pesquisar_agendamento.php">

        <p>Nome do pet:</p>
        <div><input type="text" name="valor" value="<?php echo $valor; ?>"></div>
        <div><input class="botaoacao" type="submit" value="Pesquisar"></div>
    </form>

    <?php
    if (isset($_GET['valor'])) {

        if ($_GET['valor'] != "") {

            $valor = $_GET['valor'];
            $valor = "%" . $valor . "%";

            require_once "conexao.php";

            $sql = "SELECT agendamento.*,
                    pet.nome AS nome_pet,
                    pet.foto AS foto_pet,
                    tutor.nome AS nome_tutor,
                    funcionario.nome AS nome_funcionario,
                    servicos.nome AS nome_servico
                    FROM agendamento, pet, tutor, funcionario, servicos
                    WHERE agendamento.id_pet = pet.id_pet
                    AND pet.id_tutor = tutor.id_tutor
                    AND agendamento.id_funcionario = funcionario.id_funcionario
                    AND agendamento.id_servicos = servicos.id_servicos
                    AND pet.nome LIKE ?";

            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "s", $valor);

            mysqli_stmt_execute($comando);

            $agendamentos = mysqli_stmt_get_result($comando);

            while ($agendamento = mysqli_fetch_array($agendamentos)) {
    ?>

         <div class="pesquisar">

            <h2><?php echo $agendamento['nome_pet']; ?></h2>

            <img class="fotopet" src="fotos_pet/<?php echo $agendamento['foto_pet']; ?>">

            <p>N° do agendamento: <?php echo $agendamento['id_agendamento']; ?></p>

            <p>Tutor: <?php echo $agendamento['nome_tutor']; ?></p>

            <p>Funcionário: <?php echo $agendamento['nome_funcionario']; ?></p>

            <p>Serviço: <?php echo $agendamento['nome_servico']; ?></p>

            <p>Data: <?php echo $agendamento['data']; ?></p>

            <p>Horário: <?php echo $agendamento['horario']; ?></p>

            <p>Status: <?php echo $agendamento['status']; ?></p>

            <a class="botaoeditar" href="editar_agendamento.php?id_agendamento=<?php echo $agendamento['id_agendamento']; ?>">Editar agendamento</a>
        </div>
        
        <?php
            
            }

        } 
        
        else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }

    } 
    
    else {
        $valor = "";
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
        <a class="botaovoltar" href="principal.php">Voltar</a>
</body>
</html>