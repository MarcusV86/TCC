<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>Cadastro</title>
    </head>
    <body>
        <h1>Menu</h1>
        <form method="POST" action="menu.php">
        
        <p>
            <a href="cadastro.php"> <input type="button" value = "Fazer Cadastro de um novo Paciente"> </a>
        </p>

        <p>
            <a href="excluir.php"> <input type="button" value = "Excluir Cadastro"> </a>
        </p>

        <p>
            <a href="pacientes.php"> <input type="button" value = "Verificar pacientes cadastrados"> </a>
        </p>

        </form>
        <body>
    </html>    

    <?php 
    include('conexao.php');
    session_start();
    
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);

    $result_cliente = "SELECT * FROM administrador WHERE nome = '$nome'";
    $resultado_cliente = mysqli_query($conn, $result_cliente) or die("Falha na execução do código SQL: " . $mysqli->error);

    $usuario = $resultado_cliente->fetch_assoc();
    

    

    ?>