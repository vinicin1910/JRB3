<?php
include __DIR__ . '/../../backend/src/sql.php';

header("Content-Type: application/json; charset=UTF-8");

// === Funções de categorização ===
function normalizeKidsBelt($belt) {
    $b = strtolower(trim($belt));
    $gray = ['cinza','cinza/branca','cinza/preta','branca'];
    $ylg = ['amarela','amarela/branca','amarela/preta','laranja','laranja/branca','laranja/preta','verde','verde/branca','verde/preta'];
    if (in_array($b, $gray)) return 'kids_gray_merged';
    if (in_array($b, $ylg)) return 'kids_yellow_orange_green';
    return $b;
}

function normalizeGender($gender) {
    $g = strtolower(trim($gender));
    if($g === 'm' || $g === 'masculino') return 'masculino';
    if($g === 'f' || $g === 'feminino') return 'feminino';
    return 'masculino';
}

function beltGroup($age, $belt) {
    if ($age <= 15) return normalizeKidsBelt($belt);
    $b = strtolower(trim($belt));
    $allowed = ['branca','azul','roxa','marrom','preta'];
    if (!in_array($b, $allowed)) return 'branca';
    return $b;
}

function pickDivision($age) {
    $divisions = [
        ['key'=>'pre-mirim-1','min'=>4,'max'=>5],
        ['key'=>'pre-mirim-2','min'=>6,'max'=>7],
        ['key'=>'mirim','min'=>8,'max'=>9],
        ['key'=>'infantil-1','min'=>10,'max'=>11],
        ['key'=>'infanto-juvenil-1','min'=>12,'max'=>13],
        ['key'=>'infanto-juvenil-2','min'=>14,'max'=>15],
        ['key'=>'juvenil','min'=>16,'max'=>17],
        ['key'=>'adulto','min'=>18,'max'=>29],
        ['key'=>'master-1','min'=>30,'max'=>35],
        ['key'=>'master-2','min'=>36,'max'=>40],
        ['key'=>'master-3','min'=>41,'max'=>45],
        ['key'=>'master-4','min'=>46,'max'=>50],
        ['key'=>'master-5','min'=>51,'max'=>55],
        ['key'=>'master-6','min'=>56,'max'=>60],
        ['key'=>'master-7','min'=>61,'max'=>99]
    ];
    foreach ($divisions as $d) {
        if ($age >= $d['min'] && $age <= $d['max']) return $d['key'];
    }
    return 'adulto';
}

// === Tabelas de peso ===
$weightTables = [
    'pre-mirim-1'=>[
        'masculino'=>[['label'=>'Até 19.0kg','max'=>19],['label'=>'Até 23.0kg','max'=>23],['label'=>'Até 27.0kg','max'=>27],['label'=>'Acima','max'=>999]],
        'feminino'=>[['label'=>'Até 19.0kg','max'=>19],['label'=>'Até 23.0kg','max'=>23],['label'=>'Até 27.0kg','max'=>27],['label'=>'Acima','max'=>999]]
    ],
    'pre-mirim-2'=>[
        'masculino'=>[['label'=>'Até 21.0kg','max'=>21],['label'=>'Até 25.0kg','max'=>25],['label'=>'Até 29.0kg','max'=>29],['label'=>'Até 33.0kg','max'=>33],['label'=>'Acima','max'=>999]],
        'feminino'=>[['label'=>'Até 21.0kg','max'=>21],['label'=>'Até 25.0kg','max'=>25],['label'=>'Até 29.0kg','max'=>29],['label'=>'Até 33.0kg','max'=>33],['label'=>'Acima','max'=>999]]
    ],
    'mirim'=>[
        'masculino'=>[['label'=>'Até 25.0kg','max'=>25],['label'=>'Até 29.0kg','max'=>29],['label'=>'Até 33.0kg','max'=>33],['label'=>'Até 37.0kg','max'=>37],['label'=>'Acima','max'=>999]],
        'feminino'=>[['label'=>'Até 25.0kg','max'=>25],['label'=>'Até 29.0kg','max'=>29],['label'=>'Até 33.0kg','max'=>33],['label'=>'Até 37.0kg','max'=>37],['label'=>'Acima','max'=>999]]
    ],
    // Adicione outras divisões aqui conforme necessário
];

function pickWeightClass($division, $gender, $weight) {
    global $weightTables;
    $gKey = normalizeGender($gender);
    $table = $weightTables[$division][$gKey] ?? null;
    if (!$table) return ['label'=>'Aberto','max'=>999];
    foreach ($table as $w) {
        if ($weight <= $w['max']) return $w;
    }
    return $table[count($table)-1];
}

// === Pega todos os atletas ===
$athletes_res = $conexao->query("SELECT * FROM athletes ORDER BY full_name");
$athletes_by_id = [];
while ($athlete = $athletes_res->fetch_assoc()) {
    $athletes_by_id[$athlete['id']] = $athlete;
}

// === Pega todas as equipes ===
$teams_res = $conexao->query("SELECT id, name FROM teams");
$teams_by_id = [];
while ($t = $teams_res->fetch_assoc()) {
    $teams_by_id[$t['id']] = $t['name'];
}

// === Pega todos os fights ===
$fights_res = $conexao->query("SELECT * FROM fights ORDER BY bracket_id, round, position");

$athletes_by_category = [];
$athletes_in_fights = [];

while ($f = $fights_res->fetch_assoc()) {
    $a_id = $f['a_entry_id'];
    $b_id = $f['b_entry_id'];

    $a = $a_id ? $athletes_by_id[$a_id] : null;
    $b = $b_id ? $athletes_by_id[$b_id] : null;

    $age = $a['age'] ?? $b['age'];
    $gender = $a['gender'] ?? $b['gender'];
    $belt = $a['belt'] ?? $b['belt'];
    $weight = $a['weight_kg'] ?? $b['weight_kg'];

    $division = pickDivision($age);
    $belt_group = beltGroup($age, $belt);
    $genderKey = normalizeGender($gender);
    $weight_class = pickWeightClass($division, $gender, $weight)['label'];
    $category_key = "{$division}-{$genderKey}-{$belt_group}-{$weight_class}";

    if (!isset($athletes_by_category[$category_key])) {
        $athletes_by_category[$category_key] = [
            "category_key" => $category_key,
            "fights" => [],
            "division" => $division,
            "belt_group" => $belt_group,
            "gender" => $genderKey,
            "weight_class" => $weight_class
        ];
    }

    $athletes_by_category[$category_key]['fights'][] = [
        'id' => $f['id'],
        'round' => $f['round'],
        'position' => $f['position'],
        'a_entry_id' => $a_id,
        'b_entry_id' => $b_id,
        'a_name' => $a['full_name'] ?? null,
        'b_name' => $b['full_name'] ?? null,
        'a_team' => $a_id ? ($teams_by_id[$a['team_id']] ?? null) : null,
        'b_team' => $b_id ? ($teams_by_id[$b['team_id']] ?? null) : null,
        'winner_entry_id' => $f['winner_entry_id'],
        'division' => $division,
        'belt_group' => $belt_group,
        'gender' => $genderKey,
        'weight_class' => $weight_class
    ];

    if ($a_id) $athletes_in_fights[$a_id] = true;
    if ($b_id) $athletes_in_fights[$b_id] = true;
}

// === Adiciona atletas que ainda não têm fight ===
foreach ($athletes_by_id as $id => $athlete) {
    if (isset($athletes_in_fights[$id])) continue;

    $age = $athlete['age'];
    $gender = $athlete['gender'];
    $belt = $athlete['belt'];
    $weight = $athlete['weight_kg'];

    $division = pickDivision($age);
    $belt_group = beltGroup($age, $belt);
    $genderKey = normalizeGender($gender);
    $weight_class = pickWeightClass($division, $gender, $weight)['label'];
    $category_key = "{$division}-{$genderKey}-{$belt_group}-{$weight_class}";

    if (!isset($athletes_by_category[$category_key])) {
        $athletes_by_category[$category_key] = [
            "category_key" => $category_key,
            "fights" => [],
            "division" => $division,
            "belt_group" => $belt_group,
            "gender" => $genderKey,
            "weight_class" => $weight_class
        ];
    }

    // Evita duplicar atleta
    $already_in = false;
    foreach ($athletes_by_category[$category_key]['fights'] as $f) {
        if ($f['a_entry_id'] == $id || $f['b_entry_id'] == $id) { $already_in = true; break; }
    }
    if ($already_in) continue;

    $athletes_by_category[$category_key]['fights'][] = [
        'id' => null,
        'round' => null,
        'position' => null,
        'a_entry_id' => $id,
        'b_entry_id' => null,
        'a_name' => $athlete['full_name'],
        'b_name' => null,
        'a_team' => $teams_by_id[$athlete['team_id']] ?? null,
        'b_team' => null,
        'winner_entry_id' => null,
        'division' => $division,
        'belt_group' => $belt_group,
        'gender' => $genderKey,
        'weight_class' => $weight_class
    ];
}

$brackets = array_values($athletes_by_category);
echo json_encode($brackets, JSON_UNESCAPED_UNICODE);
$conexao->close();
