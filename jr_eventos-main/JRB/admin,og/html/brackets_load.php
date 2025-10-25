<?php
header('Content-Type: application/json; charset=utf-8');
include '../../backend/src/sql.php'; // deve definir $conn ou $pdo

$sql = "SELECT f.id, f.round, f.a_entry_id, a1.name AS a_name, 
               f.b_entry_id, a2.name AS b_name, f.winner_entry_id
        FROM fights f
        LEFT JOIN athletes a1 ON f.a_entry_id = a1.id
        LEFT JOIN athletes a2 ON f.b_entry_id = a2.id
        ORDER BY f.round, f.id";

// Supondo que a conexão seja $conn
$result = $conexao->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro na consulta ao banco de dados']);
    exit;
}

$fights = [];
while ($row = $result->fetch_assoc()) {
    $fights[] = $row;
}

echo json_encode($fights);

