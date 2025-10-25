<?php
header('Content-Type: application/json');
include '../../backend/src/sql.php';

$input = json_decode(file_get_contents('php://input'), true);

if(!$input || empty($input['id']) || empty($input['winner_entry_id'])){
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Parâmetros inválidos.']);
    exit;
}

$fightId = $input['id'];
$winnerId = $input['winner_entry_id'];

try {
    $stmt = $conn->prepare("UPDATE fights SET winner_entry_id=? WHERE id=?");
    $stmt->bind_param("ii", $winnerId, $fightId);
    $stmt->execute();

    echo json_encode(['success'=>true,'message'=>'Vencedor salvo com sucesso.']);
} catch(Exception $e){
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Erro no banco', 'error'=>$e->getMessage()]);
}
