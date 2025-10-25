<?php
include __DIR__ . '/sql.php';
header("Content-Type: application/json; charset=UTF-8");

$category = $_GET['category'] ?? '';

if (!$category) {
    echo json_encode([]);
    exit;
}

// Quebra a categoria em partes
list($idadeNome, $genero, $faixa) = explode('-', $category);

// Mapeia faixa e gênero
$faixa = trim(strtolower($faixa));
$genero = trim(strtolower($genero));

// Define faixa etária
$idadeMin = 0;
$idadeMax = 99;

switch (trim(strtolower($idadeNome))) {
    case 'infantil':
        $idadeMax = 11;
        break;
    case 'infanto-juvenil 1':
        $idadeMin = 12; $idadeMax = 13;
        break;
    case 'infanto-juvenil 2':
        $idadeMin = 14; $idadeMax = 15;
        break;
    case 'juvenil':
        $idadeMin = 16; $idadeMax = 17;
        break;
    case 'adulto':
        $idadeMin = 18; $idadeMax = 29;
        break;
    case 'master':
        $idadeMin = 30;
        break;
}

// Busca atletas compatíveis
$stmt = $conexao->prepare("
    SELECT a.full_name, a.age, a.belt, a.gender, t.name AS team_name
    FROM athletes a
    LEFT JOIN teams t ON a.team_id = t.id
    WHERE LOWER(a.gender) = ?
      AND LOWER(a.belt) = ?
      AND a.age BETWEEN ? AND ?
");
$stmt->bind_param("ssii", $genero, $faixa, $idadeMin, $idadeMax);
$stmt->execute();
$result = $stmt->get_result();

$atletas = [];
while ($row = $result->fetch_assoc()) {
    $atletas[] = $row;
}

echo json_encode($atletas, JSON_UNESCAPED_UNICODE);
