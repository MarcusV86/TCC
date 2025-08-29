<?php

include_once("conexao.php");
//Verifica se os campos foram preechidos.
if(isset($_POST['nome']) || isset($_POST['cpf']) || isset($_POST['email']) 
|| isset($_POST['telefone']) || isset($_POST['dataNascimento']) || isset($_POST['senha'])) {

    if(strlen($_POST['nome']) == 0) {
        echo "Preencha seu nome";
    } 
    else if(strlen($_POST['cpf']) == 0) {
        echo "Preencha seu CPF";
    }
    else if(strlen($_POST['email']) == 0) {
        echo "Preencha seu E-mail"; 
    }
    else if(strlen($_POST['telefone']) == 0) {
        echo "Preencha seu telefone";
    }
    else if(strlen($_POST['dataNascimento']) == 0) {
        echo "Preencha sua data de nascimento"; 
    }    
    else if(strlen($_POST['senha']) == 0) {
        echo "Preencha sua senha";
    }     
    else
     {
        //
        $nome = mysqli_real_escape_string($conn, $_POST["nome"]);
        $cpf = mysqli_real_escape_string($conn, $_POST["cpf"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);
        $telefone = mysqli_real_escape_string($conn, $_POST["telefone"]);
        $dataNascimento = mysqli_real_escape_string($conn, $_POST["dataNascimento"]);
        $senha = mysqli_real_escape_string($conn, $_POST["senha"]);

        //echo "Nome: $nome <br>";

        $result_cliente = "INSERT INTO administrador (nome, cpf, email, telefone, dataNascimento, dataCadastro, senha)
        values ('$nome', '$cpf', '$email', '$telefone','$dataNascimento', NOW(), '$senha')";
        //Executa o comando da query.
        $resultado_cliente = mysqli_query($conn, $result_cliente);
        //Mostra na tela.
        echo "Cadastro concluído com sucesso!";
     }

}
?>