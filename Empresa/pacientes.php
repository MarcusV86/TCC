<?php>
//Para manter o que é escrito na barra de pesquisa
$txt_pesquisa = (isset($_POST["txt_pesquisa"]))?$_POST["txt_pesquisa"]:"";
?>
<header>    
    <h3>Pacientes</h3>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <! Estilo da pagina>
    <link rel="stylesheet" href="css/estilo.css">    
</header>

<div>
    <a href="cadastro.php"> Criar Novo Cadastro</a> 
</div>
<br></br>
<div>
    <form action ="pacientes.php" method="post">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navabar-brand" href="#">

        <input type="text" name="txt_pesquisa" placeholder="Digite o nome ou CPF">
        <input type="submit" value="pesquisar">

        
    </form>    
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<table border = "1"> 
    <thead> 
        <tr>
            <th>Matricula</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Data de Nascimento</th>
            <th>Editar</th>
        </tr>
    </thead> 
    <tbody>
        
<?php
//Conexao com o banco de dados.
include_once("conexao.php");
//Paginacao, quantidade a ser exibida por pagina.
$quantidadePag = 5;
$pagina = (isset($_GET['pagina']))?(int)$_GET['pagina']:1;
//exemplo 0 = 5 * 2 - 5 = 5.
$inicio = ($quantidadePag * $pagina) - $quantidadePag;
//pesquisar

//Mostra todos registros ou os que são referentes a pesquisa do CPF ou de nomes.
$sqlcode = "SELECT * FROM administrador  
WHERE cpf = '{$txt_pesquisa}' OR nome LIKE '%{$txt_pesquisa}%'
LIMIT $inicio, $quantidadePag";

$resultado_cliente = mysqli_query($conn, $sqlcode);

while($dados = mysqli_fetch_assoc($resultado_cliente))
{
//Linhas que se repetem + Editar.
?>

    <tr>

        <td><?=$dados["matricula"] ?></td>
        <td><?=$dados["nome"] ?></td>
        <td><?=$dados["cpf"] ?></td>
        <td><?=$dados["email"] ?></td>
        <td><?=$dados["telefone"] ?></td>
        <td><?=$dados["dataNascimento"] ?></td>
        <td><a href="editarCadastro.php?&cpf=<?=$dados["cpf"] ?>">Editar</a></td>
    
    </tr>
<?php   
}
?>
    </tbody>        
</table>
<br>
<?php
//Parte para selecao das pag.
$sqltot = "SELECT matricula FROM administrador";
$sqlresult = mysqli_query($conn, $sqltot) or die (mysqli_error($conn));
$numTot = mysqli_num_rows($sqlresult);
$totalPag = ceil($numTot/$quantidadePag);
//Primeira pagina.
echo '<a href="pacientes.php?&pagina=1">Primeira Pagina</a';

for($i = 1; $i<=$totalPag; $i++)
{
    if($i==$pagina)
    {
        echo $i;
    }
    else
    {
        echo "<a href=\"pacientes.php?&pagina=$i\">$i</a>";
    }
}

echo "<a href=\"pacientes.php?&pagina=$totalPag\">Ultima Pagina</a <br>";

echo "<br><br> Registros = $numTot";

?>

