<!DOCTYPE html>
<html lang="pt-br">
    
    <head>

        <meta charset="utf-8">
        <title>Cadastro</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
        <! Estilo da pagina>
        <link rel="stylesheet" href="css/estilo.css">    

        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    </head>
    <body>
    <div class="container">
        <h1>Cadastrar</h1>
        <form method="POST" action="cadastrar.php">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Digite o nome competo"><br><br>

        <label>CPF:</label>
        <input type="text" name="cpf" required placeholder="Digite seu CPF"><br><br>

        <label>E-mail:</label>
        <input type="email" name="email" placeholder="Digite seu e-mail"><br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" placeholder="Digite seu telefone"><br><br>

        <label>Data de Nascimento:</label>
        <input type="date" name="dataNascimento" required placeholder="Digite sua data de Nascimento"><br><br>

        <label>Senha:</label>
        <input type="password" name="senha" placeholder="Digite uma senha"><br><br>

        <input type="submit" value="Cadastrar">

        </form>
        </div>
    <body>


</html>        
