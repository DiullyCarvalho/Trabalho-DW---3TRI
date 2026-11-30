<?php
require_once "conexao.php";

$id_funcionario = $_POST['id_funcionario'];
$nome= $_POST['nome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];


$sql = "UPDATE funcionario SET nome = ?, cpf = ?, email = ? WHERE id_funcionario = ?";


$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssi", $nome, $cpf, $email, $id_funcionario);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_funcionario.php");
    exit;

    
} else {
    echo "Erro ao editar funcionario.";
}
?>