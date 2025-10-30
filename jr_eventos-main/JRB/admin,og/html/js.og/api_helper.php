<?php
// reset_campeonato.php - Resetar campeonato (equivalente ao Node.js)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    
    try {
        // Conexão com o banco de dados - ajuste com suas credenciais
        $pdo = new PDO('mysql:host=localhost;dbname=seu_banco;charset=utf8', 'usuario', 'senha');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Pega campeonato ativo
        $stmt = $pdo->query("SELECT id FROM championships WHERE is_active = 1 ORDER BY start_date DESC LIMIT 1");
        $champ = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$champ) {
            echo json_encode(['success' => false, 'error' => 'Nenhum campeonato ativo']);
            exit;
        }
        
        $champ_id = $champ['id'];
        
        // Apaga registros relacionados a esse campeonato
        $tables = [
            'registrations' => 'championship_id',
            'athlete_categories' => 'championship_id', 
            'brackets' => 'championship_id',
            'team_scores' => 'championship_id'
        ];
        
        foreach ($tables as $table => $column) {
            $stmt = $pdo->prepare("DELETE FROM $table WHERE $column = ?");
            $stmt->execute([$champ_id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Campeonato resetado com sucesso']);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
}
?>