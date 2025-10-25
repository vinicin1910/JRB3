<?php
include __DIR__ . '/../../../backend/src/sql.php';

$nome      = trim($_POST["full_name"] ?? '');
$faixa     = trim($_POST["belt"] ?? '');
$genero    = trim($_POST["gender"] ?? '');
$idade     = intval($_POST["age"] ?? 0);
$peso      = floatval($_POST["weight_kg"] ?? 0);
$equipe_id = intval($_POST["team_id"] ?? 0);

if ($nome && $faixa && $genero && $idade > 0 && $peso > 0 && $equipe_id > 0) {
    $sql = "INSERT INTO athletes (full_name, belt, gender, age, weight_kg, team_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);

    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(["error" => "Erro no prepare: " . $conexao->error]);
        exit;
    }

    $stmt->bind_param("sssidi", $nome, $faixa, $genero, $idade, $peso, $equipe_id);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Inscrição registrada com sucesso!",
            "id"      => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Erro ao salvar: " . $stmt->error]);
    }

    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(["error" => "Todos os campos são obrigatórios."]);
}

$conexao->close();


