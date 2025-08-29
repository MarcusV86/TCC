<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "clinica";

//Cria conexao (em caso de falha eh alertado).

$conn = mysqli_connect($servidor, $usuario, $senha, $dbname) or die ("Erro!" . mysqli_connect_error());

?>