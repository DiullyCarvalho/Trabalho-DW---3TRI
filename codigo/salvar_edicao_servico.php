<?php
require_once "conexao.php";

$id_servicos = $_POST['id_servicos'];
$nome= $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];

$sql = "UPDATE servicos
        SET nome = ?, descricao = ?, preco = ?
        WHERE id_servicos = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssdi", $id_servico, $nome, $descricao, $preco);

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ssdi", $nome, $descricao, $preco, $id_servicos);

if (mysqli_stmt_execute($comando)) {
    header("Location: listar_servicos.php");
    exit;

    
} else {
    echo "Erro ao editar serviço.";
}
?>