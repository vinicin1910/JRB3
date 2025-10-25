<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Recebe os dados do chaveamento
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    // Caminho do arquivo brackets_data.json (mesma pasta)
    $file = __DIR__ . "/brackets_data.json";

    // Salva os dados no JSON
    if (file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo json_encode(["status" => "ok", "message" => "Arquivo brackets_data.json atualizado com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro ao salvar o arquivo brackets_data.json."]);
    }
} else {
    echo json_encode(["status" => "erro", "message" => "Nenhum dado recebido."]);
}
?>
