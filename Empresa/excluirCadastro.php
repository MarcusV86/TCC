<?php
include_once("conexao.php");
//Verifica se os campos foram preechidos.
if(isset($_POST['cpf']))

{
    $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_STRING);
    $result_cliente = "DELETE from administrador WHERE cpf = $cpf";
    //Executa o comando da query.
    $resultado_cliente = mysqli_query($conn, $result_cliente);
    //Mostra na tela.
    echo "Excluido com sucesso!";
}

?>
