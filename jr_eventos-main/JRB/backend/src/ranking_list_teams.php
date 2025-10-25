<?php
include __DIR__ . '/../../backend/src/sql.php';

header("Content-Type: application/json; charset=UTF-8");

// Seleciona atletas e suas medalhas, ignorando categoria absoluto
$sql = "
SELECT 
    t.name AS team_name,
    SUM(r.gold) AS gold,
    SUM(r.silver) AS silver,
    SUM(r.bronze) AS bronze,
    SUM(r.gold*9 + r.silver*6 + r.bronze*3) AS points
FROM ranking r
LEFT JOIN athletes a ON r.athlete_name = a.full_name
LEFT JOIN teams t ON a.team_id = t.id
WHERE r.category NOT LIKE '%absoluto%'
GROUP BY t.name
ORDER BY points DESC, gold DESC, silver DESC, bronze DESC
";

$result = $conexao->query($sql);

$ranking = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $ranking[] = [
            'team'   => $row['team_name'] ?: 'Sem equipe',
            'gold'   => intval($row['gold']),
            'silver' => intval($row['silver']),
            'bronze' => intval($row['bronze']),
            'points' => intval($row['points']),
        ];
    }
}

$conexao->close();

echo json_encode($ranking, JSON_UNESCAPED_UNICODE);
?>
