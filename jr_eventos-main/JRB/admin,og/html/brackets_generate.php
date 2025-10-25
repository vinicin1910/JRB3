<?php
include __DIR__ . '/../../backend/src/sql.php';
header("Content-Type: application/json; charset=UTF-8");

// 1️⃣ Pega todos os atletas com info completa
$athletes = [];
$res = $conexao->query("SELECT id, full_name, belt, gender, age, weight_kg FROM athletes ORDER BY belt, full_name");
while ($row = $res->fetch_assoc()) {
    $athletes[] = $row;
}

if(count($athletes) < 2){
    echo json_encode(["success"=>false,"message"=>"Não há atletas suficientes"]);
    exit;
}

// 2️⃣ Funções auxiliares para definir categoria
function normalizeKidsBelt($belt){
    $b = strtolower(trim($belt));
    $gray = ['cinza','cinza/branca','cinza/preta','branca'];
    $ylg = ['amarela','amarela/branca','amarela/preta','laranja','laranja/branca','laranja/preta','verde','verde/branca','verde/preta'];
    if(in_array($b,$gray)) return 'kids_gray_merged';
    if(in_array($b,$ylg)) return 'kids_yellow_orange_green';
    return $b;
}

function beltGroup($age, $belt){
    if($age <= 15) return normalizeKidsBelt($belt);
    $b = strtolower(trim($belt));
    $allowed = ['branca','azul','roxa','marrom','preta'];
    if(!in_array($b,$allowed)) return 'branca';
    return $b;
}

function pickDivision($age){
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
    foreach($divisions as $d){
        if($age >= $d['min'] && $age <= $d['max']) return $d['key'];
    }
    return 'adulto';
}

function normalizeGender($gender){
    $g = strtolower(trim($gender));
    if($g==='m'||$g==='masculino') return 'masculino';
    if($g==='f'||$g==='feminino') return 'feminino';
    return 'masculino';
}

// 3️⃣ Agrupa atletas por categoria
$categories = [];
foreach($athletes as $a){
    $division = pickDivision($a['age']);
    $belt_group = beltGroup($a['age'], $a['belt']);
    $gender = normalizeGender($a['gender']);
    $category_key = "{$division}-{$gender}-{$belt_group}";
    $categories[$category_key][] = $a;
}

// 4️⃣ Cria campeonato genérico
$championship_name = "Campeonato Genérico";
$res = $conexao->query("SELECT id FROM championships WHERE name = '$championship_name' LIMIT 1");
if ($res->num_rows > 0) {
    $championship_id = $res->fetch_assoc()['id'];
} else {
    $conexao->query("INSERT INTO championships (name) VALUES ('$championship_name')");
    $championship_id = $conexao->insert_id;
}

// 5️⃣ Limpa brackets antigos
$conexao->query("DELETE f FROM fights f JOIN brackets b ON f.bracket_id = b.id WHERE b.championship_id = $championship_id");
$conexao->query("DELETE FROM brackets WHERE championship_id = $championship_id");

// 6️⃣ Cria brackets por categoria e lutas
foreach($categories as $catKey => $athletesCat){
    shuffle($athletesCat);
    $conexao->query("INSERT INTO brackets (championship_id, category_key) VALUES ($championship_id, '$catKey')");
    $bracket_id = $conexao->insert_id;

    $position = 1;
    for($i=0;$i<count($athletesCat);$i+=2){
        $a = $athletesCat[$i]['id'];
        $b = $athletesCat[$i+1]['id'] ?? null;
        $stmt = $conexao->prepare("INSERT INTO fights (bracket_id, round, position, a_entry_id, b_entry_id) VALUES (?, 1, ?, ?, ?)");
        $stmt->bind_param("iiii", $bracket_id, $position, $a, $b);
        $stmt->execute();
        $stmt->close();
        $position++;
    }
}

echo json_encode(["success"=>true,"message"=>"Chaveamento gerado com sucesso"]);
$conexao->close();
