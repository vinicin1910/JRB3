<?php
header('Content-Type: application/json');

// VERIFICAÇÃO DE SEGURANÇA
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

if (!isset($_POST['action']) || $_POST['action'] !== 'create_preference') {
    echo json_encode(['success' => false, 'error' => 'Ação inválida']);
    exit;
}

// SEU ACCESS_TOKEN - COLE APENAS O TOKEN ENTRE AS ASPAS
$access_token = "APP_USR-7511893264326679-102914-df0f38e3412ee8c9b156e2483f1543fe-2954696463";

// Dados da preferência
$preference_data = array(
    'items' => array(
        array(
            'title' => 'Inscrição Jiu-Jitsu',
            'quantity' => 1,
            'currency_id' => 'BRL',
            'unit_price' => 120.00
        )
    ),
    'back_urls' => array(
        'success' => 'https://www.mercadopago.com.br',
        'failure' => 'https://www.mercadopago.com.br'
    )
);

// Configuração do cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $access_token,
    'Content-Type: application/json'
));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(array('success' => false, 'error' => 'Erro: ' . $error));
} else {
    $data = json_decode($response, true);
    if (isset($data['id'])) {
        echo json_encode(array(
            'success' => true,
            'preference_id' => $data['id'],
            'init_point' => $data['init_point']
        ));
    } else {
        echo json_encode(array(
            'success' => false, 
            'error' => $data['message'] ?? 'Erro ao criar pagamento'
        ));
    }
}
?>