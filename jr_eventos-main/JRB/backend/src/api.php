<?php
// api.php - Endpoints principais da API em PHP
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Conexão com banco - ajuste com suas credenciais
try {
    $pdo = new PDO('mysql:host=localhost;dbname=seu_banco;charset=utf8', 'usuario', 'senha');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erro de conexão: ' . $e->getMessage()]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Roteamento simples
if (strpos($path, '/api/admin/championships') !== false) {
    handleChampionships($method, $pdo);
} elseif (strpos($path, '/api/admin/teams') !== false) {
    handleTeams($method, $pdo);
} else {
    echo json_encode(['success' => false, 'error' => 'Endpoint não encontrado']);
}

function handleChampionships($method, $pdo) {
    switch ($method) {
        case 'POST':
            createChampionship($pdo);
            break;
        case 'GET':
            listChampionships($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'error' => 'Método não permitido']);
            break;
    }
}

function handleTeams($method, $pdo) {
    switch ($method) {
        case 'POST':
            createTeam($pdo);
            break;
        case 'GET':
            listTeams($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'error' => 'Método não permitido']);
            break;
    }
}

// Criar campeonato
function createChampionship($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? '';
        $start_date = $input['start_date'] ?? '';
        $fee_amount = $input['fee_amount'] ?? 0;
        
        if (!$name || !$start_date) {
            echo json_encode(['success' => false, 'error' => 'Nome e data são obrigatórios']);
            return;
        }
        
        $deadlines = computeDeadlines($start_date);
        
        $stmt = $pdo->prepare(
            "INSERT INTO championships (name, start_date, inscription_deadline, change_deadline, fee_amount) 
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $start_date, $deadlines['inscription_deadline'], $deadlines['change_deadline'], $fee_amount]);
        
        $championship_id = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'id' => $championship_id,
            'name' => $name,
            'start_date' => $start_date,
            'inscription_deadline' => $deadlines['inscription_deadline'],
            'change_deadline' => $deadlines['change_deadline'],
            'fee_amount' => $fee_amount
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Listar campeonatos
function listChampionships($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM championships ORDER BY created_at DESC");
        $championships = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $championships]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Criar equipe
function createTeam($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? '';
        
        if (!$name) {
            echo json_encode(['success' => false, 'error' => 'Nome da equipe é obrigatório']);
            return;
        }
        
        $stmt = $pdo->prepare("INSERT INTO teams (name) VALUES (?)");
        $stmt->execute([$name]);
        
        $team_id = $pdo->lastInsertId();
        
        echo json_encode(['success' => true, 'id' => $team_id, 'name' => $name]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Listar equipes
function listTeams($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM teams ORDER BY name");
        $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $teams]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Helper para calcular prazos
function computeDeadlines($start_date) {
    $start = new DateTime($start_date);
    $inscription_deadline = $start->modify('-2 days')->format('Y-m-d');
    $change_deadline = $start->modify('+1 day')->format('Y-m-d'); // -1 day from original
    
    return [
        'inscription_deadline' => $inscription_deadline,
        'change_deadline' => $change_deadline
    ];
}
?>