    <?php
// helpers.php
// Todas as funções utilitárias

function normalizeKidsBelt($belt) {
    $b = strtolower(trim((string)$belt));
    $gray = ['cinza','cinza/branca','cinza/preta','branca'];
    $ylg = ['amarela','amarela/branca','amarela/preta','laranja','laranja/branca','laranja/preta','verde','verde/branca'];
    if (in_array($b, $gray)) return 'kids_gray_merged';
    if (in_array($b, $ylg)) return 'kids_yellow_orange_green';
    return $b;
}

function beltGroup($belt, $age) {
    if ((int)$age <= 15) return normalizeKidsBelt($belt);
    $b = strtolower(trim((string)$belt));
    $allowed = ['branca','azul','roxa','marrom','preta'];
    if (!in_array($b, $allowed)) return 'branca';
    return $b;
}

function categoriaEtaria($idade) {
    if ($idade <= 5) return 'pre-mirim-1';
    if ($idade <= 6) return 'pre-mirim-2';
    if ($idade <= 8) return 'mirim';    
    if ($idade <= 10) return 'infantil-1';
    if ($idade <= 12) return 'infanto-juvenil-1';
    if ($idade <= 14) return 'infanto-juvenil-2';
    if ($idade <= 17) return 'juvenil';
    if ($idade <= 29) return 'adulto';
    if ($idade <= 32) return 'master-1';
    if ($idade <= 35) return 'master-2';
    if ($idade <= 38) return 'master-3';
    if ($idade <= 41) return 'master-4';
    if ($idade <= 44) return 'master-5';
    if ($idade <= 47) return 'master-6';
    return 'master-7';
}

function faixaPeso($categoria, $genero, $peso, $config) {
    $genero = strtolower(trim($genero));
    $peso = floatval($peso);

    if (!isset($config[$categoria][$genero])) return 'Sem faixa';

    foreach ($config[$categoria][$genero] as $faixa) {
        if ($peso <= $faixa['max']) return $faixa['label'];
    }
    return 'Sem faixa';
}
?>
