<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="css/estilo.css">
    
    <title>Login</title>
</head>

<body>
<main>
    <header>
        <!centralizar>
        <div class="container">
            <div class="box">
            <h1>Entre na sua conta</h1>
            <form method="POST" action="login.php">
                <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <a class="navabar-brand" href="#">
                <! Imagem>
                <img src="img/havenice.jpg" alt="Agende sua consulta" width="120">        
                <br></br>
                <p>
                    <label>CPF</label>
                    <input type="text" name="cpf">
                </p>
                <p>
                    <label>Senha</label>
                    <input type="password" name="senha">
                </p>
                <p>
                    <button type="Submit">Entrar</button>                   
                </p>
                
                <div class="collapse nabar-collapse" id="conteudoNavbarSupor"></div>
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item active"><a href="cadastro.php"></a></li>
                    </ul>
                    
                
                </nav>
                
            </form>
            <a href="cadastro.php"> Não tem cadastro?</a>
            </div>
        </div>
    </header>    

</main>
<!rodapé>
<footer class="container-fluid fixed-botoom bg-dark">

<div class="text-center">Agendamento 1.0</div>

</footer>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
</body>
</html>

