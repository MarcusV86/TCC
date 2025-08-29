<?php
include('conexao.php');

if(isset($_POST['cpf']) || isset($_POST['senha'])) {

    if(strlen($_POST['cpf']) == 0) {
        echo "Preencha seu CPF";
    } else if(strlen($_POST['senha']) == 0) {
        echo "Preencha sua senha";
    } else {

        $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_STRING);
        $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);

        $result_cliente = "SELECT * FROM administrador WHERE cpf = '$cpf' AND senha = '$senha'";
        $resultado_cliente = mysqli_query($conn, $result_cliente) or die("Falha na execucao do código SQL: " . $mysqli->error);
        //Verifica o retorno da quantidade de usuarios encontrados conforme digitado nos campos. (se ja existe cadastrado.)
        $quantidade = $resultado_cliente->num_rows;

        if($quantidade == 1) {
            
            $usuario = $resultado_cliente->fetch_assoc();

            if(!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['email'] = $usuario['email'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: menu.php");

        } else {
            echo "Falha ao logar! CPF ou senha incorretos";
        }

    }
}

?>