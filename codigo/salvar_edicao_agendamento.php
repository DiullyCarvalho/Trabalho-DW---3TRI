<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id_agendamento = $_POST['id_agendamento'];
$id_pet = $_POST['id_pet'];
$id_funcionario = $_POST['id_funcionario'];
$id_servicos = $_POST['id_servicos'];
$data = $_POST['data'];
$horario = $_POST['horario'];
$status = $_POST['status'];

$sql = "SELECT * FROM agendamento WHERE data = ? AND horario = ? AND id_agendamento != ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssi", $data, $horario, $id_agendamento);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

if (mysqli_num_rows($resultado) > 0) {
    echo "<p>Já existe um agendamento nessa data e horário!</p>";

    echo "<a href='editar_agendamento.php?id_agendamento=$id_agendamento'>Voltar</a>";

    exit;
}
?>