<?php
include __DIR__ . '/sql.php';
header("Content-Type: application/json; charset=UTF-8");

// Seleciona os combates com nomes dos atletas e category_key
$sql = "
SELECT f.id, f.bracket_id, b.category_key, f.round,
       f.a_entry_id, f.b_entry_id,
       a.full_name AS a_name,
       b2.full_name AS b_name,
       f.winner_entry_id
FROM fights f
LEFT JOIN athletes a ON a.id = f.a_entry_id
LEFT JOIN athletes b2 ON b2.id = f.b_entry_id
LEFT JOIN brackets b ON b.id = f.bracket_id
ORDER BY f.bracket_id, f.round, f.id
";

$res = $conexao->query($sql);

if (!$res) {
    echo json_encode([]);
    exit;
}

// Agrupa por categoria
$categories = [];

while ($row = $res->fetch_assoc()) {
    $catKey = $row['category_key'];
    if (!isset($categories[$catKey])) {
        $categories[$catKey] = [
            'category_key' => $catKey,
            'fights' => []
        ];
    }

    $categories[$catKey]['fights'][] = [
        'id' => $row['id'],
        'round' => $row['round'],
        'a_entry_id' => $row['a_entry_id'],
        'b_entry_id' => $row['b_entry_id'],
        'a_name' => $row['a_name'],
        'b_name' => $row['b_name'],
        'winner' => $row['winner_entry_id']
    ];
}

echo json_encode(array_values($categories), JSON_UNESCAPED_UNICODE);

$conexao->close();
?>
