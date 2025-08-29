
<header>    
    <h3>Horários</h3>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <! Estilo da pagina>
    <link rel="stylesheet" href="css/estilo.css">    
</header>

<div>
    <a href="agendamento.php"> Criar Novo Agendamento</a> 
</div>
<br></br>
<div>
    <form action ="agendamento.php" method="post">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navabar-brand" href="#">

        <input type="text" name="txt_pesquisa" placeholder="Digite número da consulta">
        <input type="submit" value="pesquisar">

        
    </form>    
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<table border = "1"> 
    <thead> 
        <tr>
            <th>Número do evento</th>
            <th>Descrição</th>
            <th>Data Consulta</th>
            <th>Hora Consulta</th>
            <th>Data e hora da solicitação</th>
            
            <th>Alterar</th>
            <th>Status</th>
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
//Pesquisar
$txt_pesquisa = (isset($_POST["txt_pesquisa"]))?$_POST["txt_pesquisa"]:"";
//Mostra todos registros ou os que são referentes a pesquisa do CPF ou de nomes.
$sqlcode = "SELECT * FROM agendamentos 
WHERE id = '{$txt_pesquisa}' OR descricao LIKE '%{$txt_pesquisa}%'
ORDER BY status_consulta
LIMIT $inicio, $quantidadePag";

$resultado_cliente = mysqli_query($conn, $sqlcode);

while($dados = mysqli_fetch_assoc($resultado_cliente))
{
//Linhas que se repetem + Editar.
?>

    <tr>
        <td><?=$dados["id"] ?></td>
        <td><?=$dados["descricao"] ?></td>
        <td><?=$dados["data_consulta"] ?></td>
        <td><?=$dados["hora_consulta"] ?></td>
        <td><?=$dados["data_hora_marcacao"] ?></td>
        
        <td><a href="alterarAgendamento.php?&cpf=<?=$dados["id"] ?>">Alterar</a></td>
        <! Verificar Status depois>
        <td>
            <a class="btn btn-secondary btn-sm" href="#">
                <?php
                    if($dados['status_consulta']==0){
                        echo '<i class="bi bi-square"></i';
                    }else{
                        echo '<i class="bi bi-check-square"></i';
                    }
                ?>
            </a>
        </td>
    
    </tr>
<?php   
}
?>
    </tbody>        
</table>
<br>
<?php
//Parte para selecao das pag.
$sqltot = "SELECT id FROM agendamentos";
$sqlresult = mysqli_query($conn, $sqltot) or die (mysqli_error($conn));
$numTot = mysqli_num_rows($sqlresult);
$totalPag = ceil($numTot/$quantidadePag);
//Primeira pagina.
echo '<a href="agendamento.php?&pagina=1">Primeira Pagina</a';

for($i = 1; $i<=$totalPag; $i++)
{
    if($i==$pagina)
    {
        echo $i;
    }
    else
    {
        echo "<a href=\"agendamento.php?&pagina=$i\">$i</a>";
    }
}

echo "<a href=\"agendamento.php?&pagina=$totalPag\">Ultima Pagina</a <br>";

echo "<br><br> Registros = $numTot";

?>