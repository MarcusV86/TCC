<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    // Verifica se o horário já está agendado
    $stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE data = :data AND hora = :hora");
    $stmt->execute(['data' => $data, 'hora' => $hora]);
    
    if ($stmt->rowCount() > 0) {
        echo "Este horário já está agendado!";
    } else {
        // Salva o agendamento no banco de dados
        $stmt = $pdo->prepare("INSERT INTO agendamentos (nome, data, hora) VALUES (:nome, :data, :hora)");
        $stmt->execute(['nome' => $nome, 'data' => $data, 'hora' => $hora]);
        echo "Agendamento realizado com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Horário</title>
</head>
<body>
    <h1>Agendamento de Horário</h1>
    <form method="POST">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>
        
        <label for="data">Data:</label><br>
        <input type="date" id="data" name="data" required><br><br>
        
        <label for="hora">Hora:</label><br>
        <input type="time" id="hora" name="hora" required><br><br>
        
        <button type="submit">Agendar</button>
    </form>
</body>
</html>
