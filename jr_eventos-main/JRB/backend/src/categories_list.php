<?php
include __DIR__ . '/sql.php'; // Ajuste o caminho conforme seu projeto

header("Content-Type: application/json; charset=UTF-8");

// Funções de normalização
function normalizeGender($gender) {
    $g = strtolower(trim($gender));
    if (in_array($g, ['f', 'feminino', 'fem'])) return 'feminino';
    if (in_array($g, ['m', 'masculino', 'masc'])) return 'masculino';
    return 'masculino';
}

function normalizeKidsBelt($belt) {
    $b = strtolower(trim($belt));
    $gray = ['cinza','cinza/branca','cinza/preta','branca'];
    $ylg = ['amarela','amarela/branca','amarela/preta','laranja','laranja/branca','laranja/preta','verde','verde/branca','verde/preta'];
    if (in_array($b, $gray)) return 'kids_gray_merged';
    if (in_array($b, $ylg)) return 'kids_yellow_orange_green';
    return $b;
}

function beltGroup($age, $belt) {
    if ($age <= 15) return normalizeKidsBelt($belt);
    $b = strtolower(trim($belt));
    $allowed = ['branca','azul','roxa','marrom','preta'];
    if (!in_array($b, $allowed)) return 'branca';
    return $b;
}

function pickDivision($age) {
    if ($age <= 15) return 'criança';
    return 'adulto';
}

// Pega todos os atletas
$athletes_res = $conexao->query("
    SELECT a.*, t.name AS team_name
    FROM athletes a
    LEFT JOIN teams t ON a.team_id = t.id
    ORDER BY a.full_name
");

$categories = [];

while ($athlete = $athletes_res->fetch_assoc()) {
    $age = $athlete['age'];
    $gender = normalizeGender($athlete['gender']);
    $belt = $athlete['belt'];

    $division = pickDivision($age);
    $genderKey = $division === 'criança' ? 'criança' : $gender;
    $belt_group = beltGroup($age, $belt);

    $category_key = "{$division} - {$genderKey} - {$belt_group}";

    if (!isset($categories[$category_key])) {
        $categories[$category_key] = [
            'category_key' => $category_key,
            'count' => 0,
            'athletes' => []
        ];
    }

    $categories[$category_key]['count'] += 1;
    $categories[$category_key]['athletes'][] = [
        'full_name' => $athlete['full_name'],
        'age' => $athlete['age'],
        'belt' => $athlete['belt'],
        'team_name' => $athlete['team_name'] ?? null
    ];
}

echo json_encode(array_values($categories), JSON_UNESCAPED_UNICODE);

$conexao->close();
?>
