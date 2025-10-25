<?php
include __DIR__ . '/sql.php'; // conexão com o DB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['full_name'] ?? '';
    $faixa = $_POST['belt'] ?? '';
    $genero = $_POST['gender'] ?? '';
    $idade = intval($_POST['age'] ?? 0);
    $peso = floatval($_POST['weight_kg'] ?? 0);
    $team_id = intval($_POST['team_id'] ?? 0);

    if ($nome && $faixa && $genero && $idade && $peso && $team_id) {
        $stmt = $conexao->prepare("
            INSERT INTO athletes (full_name, belt, gender, age, weight_kg, team_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssidi", $nome, $faixa, $genero, $idade, $peso, $team_id);

        if ($stmt->execute()) {
            // Redireciona para index.html após sucesso
            header("Location: ../../public.atleta/css/html.atleta/index.html");
            exit;
        } else {
            echo "❌ Erro ao salvar: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Todos os campos são obrigatórios.";
    }
}

$conexao->close();
?>
