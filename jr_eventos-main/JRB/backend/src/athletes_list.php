<?php
include __DIR__ . '/../../backend/src/sql.php'; // conexão $conexao

header('Content-Type: application/json; charset=utf-8');

$athletes = [];

// Consulta SQL sem 'status'
$sql = "
    SELECT 
        a.full_name, 
        a.belt, 
        a.age, 
        t.name AS team_name
    FROM athletes a
    JOIN teams t ON a.team_id = t.id
    ORDER BY a.full_name ASC
";

if ($result = $conexao->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $athletes[] = [
            'full_name' => $row['full_name'],
            'belt'      => $row['belt'],
            'age'       => (int)$row['age'],
            'team_name' => $row['team_name']
        ];
    }
    $result->free();
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao consultar atletas: ' . $conexao->error], JSON_UNESCAPED_UNICODE);
    $conexao->close();
    exit;
}

echo json_encode($athletes, JSON_UNESCAPED_UNICODE);

$conexao->close();
?>
