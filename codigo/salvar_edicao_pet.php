<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id_pet = $_POST['id_pet'];
$nome = $_POST['nome'];
$id_tutor = $_POST['id_tutor'];
$especie = $_POST['especie'];
$raca = $_POST['raca'];
$sexo_biologico = $_POST['sexo_biologico'];
$idade = $_POST['idade'];
$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

if (isset($_POST['vacinado'])) {
    $vacinado = "Sim";
} else {
    $vacinado = "Não";
}

if (isset($_POST['castrado'])) {
    $castrado = "Sim";
} else {
    $castrado = "Não";
}

$sql = "SELECT foto FROM pet WHERE id_pet = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id_pet);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$pet = mysqli_fetch_array($resultado);

$novo_nome = $pet['foto'];

if ($nome_arquivo != "") {

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $nome_foto = uniqid() . "." . $extensao;

    $caminho_destino = "fotos_pet/" . $nome_foto;

    if (move_uploaded_file($caminho_temporario, $caminho_destino)) {
        $novo_nome = $nome_foto;
    }
}

$sql = "UPDATE pet SET nome = ?, id_tutor = ?, especie = ?, raca = ?, sexo_biologico = ?, idade = ?, vacinado = ?, castrado = ?, foto = ? WHERE id_pet = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sisssssssi", $nome, $id_tutor, $especie, $raca, $sexo_biologico, $idade, $vacinado, $castrado, $novo_nome, $id_pet);

mysqli_stmt_execute($comando);

header("Location: listar_pet.php");

?>