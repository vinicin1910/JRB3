<?php
include __DIR__ . '/../../backend/src/sql.php';

header("Content-Type: application/json; charset=UTF-8");

// Seleciona atletas e suas medalhas, incluindo o nome da equipe
// Ignora categoria absoluto
$sql = "
SELECT 
    r.athlete_name,
    t.name AS team_name,
    r.category,
    r.gold,
    r.silver,
    r.bronze,
    (r.gold*9 + r.silver*6 + r.bronze*3) AS points
FROM ranking r
LEFT JOIN athletes a ON r.athlete_name = a.full_name
LEFT JOIN teams t ON a.team_id = t.id
WHERE r.category NOT LIKE '%absoluto%'
ORDER BY points DESC, r.gold DESC, r.silver DESC, r.bronze DESC
";

$result = $conexao->query($sql);

$ranking = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $ranking[] = [
            'athlete_name' => $row['athlete_name'],
            'team_name'    => $row['team_name'] ?: 'Sem equipe',
            'category'     => $row['category'],
            'gold'         => intval($row['gold']),
            'silver'       => intval($row['silver']),
            'bronze'       => intval($row['bronze']),
            'points'       => intval($row['points']),
        ];
    }
}

$conexao->close();

echo json_encode($ranking, JSON_UNESCAPED_UNICODE);
