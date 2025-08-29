<?php
//Conexao com o banco de dados.
include_once("conexao.php");

$nome = mysqli_real_escape_string($conn, $_POST["nome"]);
$cpf = mysqli_real_escape_string($conn, $_POST["cpf"]);
$email = mysqli_real_escape_string($conn, $_POST["email"]);
$telefone = mysqli_real_escape_string($conn, $_POST["telefone"]);
$dataNascimento = mysqli_real_escape_string($conn, $_POST["dataNascimento"]);

$result_cliente = "UPDATE administrador SET
nome = '$nome',
cpf = '$cpf',
email = '$email',
telefone = '$telefone',
dataNascimento = '$dataNascimento'
WHERE cpf = '$cpf'";
//Executa o comando da query.
$resultado_cliente = mysqli_query($conn, $result_cliente);
//Mostra na tela.
echo "Atualização de cadastro concluído com sucesso!";
///Implementar um voltar para menu.
?>