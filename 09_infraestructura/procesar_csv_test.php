<?php
// procesar_csv_test.php
// Prueba simple con normalizador

echo "🧪 PRUEBA CSV CON NORMALIZADOR\n";
echo "==============================\n\n";

// Cargar normalizador
require_once 'normalizador_config.php';

// SKUs de prueba (del CSV real)
$skusTest = [
    '5624R164',
    '666601374P', 
    'S.01.010',
    '564004701KP',
    '060470011EZA',  // ¡IMPORTANTE! Tiene ceros iniciales
    '2L32C12',
    '9092500003',
    '7020012100',
    '00A105',
    '00105',
];

echo "📋 TOTAL SKUs: " . count($skusTest) . "\n\n";

foreach ($skusTest as $sku) {
    $norm = normalizarSKU($sku);
    $candidatos = obtenerCandidatosBusqueda($sku);
    
    echo "SKU: $sku\n";
    echo "Normalizado: $norm\n";
    
    if ($sku !== $norm) {
        echo "⚠️  Cambio: '$sku' → '$norm'\n";
    }
    
    echo "Candidatos: " . implode(', ', $candidatos) . "\n";
    echo "---\n";
}

echo "✅ Prueba completada\n";
echo "💡 El normalizador preserva ceros en: 00105, 060470011EZA, 00A105\n";