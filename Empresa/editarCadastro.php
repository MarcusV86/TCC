<?php
//Conexao com o banco de dados.
include_once("conexao.php");

$cpf = $_GET["cpf"];
$sql = "SELECT * FROM administrador WHERE cpf = $cpf";
//resultado pesquisa.
$result = mysqli_query($conn, $sql) or die ("Erro ao recuperar o registro") . mysqli_error ($conn);
$dados = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>Editar cadastro</title>
    </head>
    <body>
        <h1>Atualizar</h1>
        <form method="POST" action="atualizar.php">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?=$dados["nome"]?>">

        <label>CPF:</label>
        <input type="text" name="cpf" value="<?=$dados["cpf"]?>">

        <label>E-mail:</label>
        <input type="email" name="email" value="<?=$dados["email"]?>">

        <label>Telefone:</label>
        <input type="text" name="telefone" value="<?=$dados["telefone"]?>">

        <label>Data de Nascimento:</label>
        <input type="date" name="dataNascimento" value="<?=$dados["dataNascimento"]?>">

        <input type="submit" value="Atualizar" name="atualizarPaciente">

        </form>
    <body>
</html>        

