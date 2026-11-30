<?php
require_once "conexao.php";

$id_servicos = $_POST['id_tutor'];
$nome= $_POST['nome'];
$cpf = $_POST['cpf'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$endereco = $_POST['endereco'];


$sql = "UPDATE tutor SET nome = ?, cpf = ?, telefone = ?, email = ?, endereco = ? WHERE id_tutor = ?";


$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssssi", $nome, $cpf, $telefone, $email, $endereco, $id_tutor);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_tutor.php");
    exit;

    
} else {
    echo "Erro ao editar tutor.";
}
?>