<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

// Caminho para o arquivo JSON salvo pelo professor
$file = __DIR__ . "/brackets_data.json";

if (file_exists($file)) {
    $data = file_get_contents($file);
    echo $data;
} else {
    // Retorna um JSON vazio caso ainda não exista
    echo json_encode([]);
}
?>
