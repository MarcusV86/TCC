<?php
include 'conexao.php';

$stmt = $pdo->query("SELECT * FROM agendamentos ORDER BY data, hora");

echo "<h1>Agendamentos</h1>";
echo "<table border='1'>
        <tr>
            <th>Nome</th>
            <th>Data</th>
            <th>Hora</th>
        </tr>";

while ($row = $stmt->fetch()) {
    echo "<tr>
            <td>" . htmlspecialchars($row['nome']) . "</td>
            <td>" . htmlspecialchars($row['data']) . "</td>
            <td>" . htmlspecialchars($row['hora']) . "</td>
        </tr>";
}

echo "</table>";
?>
