<?php
// normalizador_config.php
// Configuración central del sistema de normalización

// Ruta al normalizador corregido
define('NORMALIZADOR_PATH', __DIR__ . '/../01_athanorIgnis/athanorIgnis_normalizador_skus_V2_corregido.php');

// Cargar el normalizador corregido
require_once NORMALIZADOR_PATH;

/**
 * Función global para normalizar SKUs (para uso en todo el sistema)
 */
function normalizarSKU($sku, $preservarCeros = true) {
    return NormalizadorSkusV2Corregido::normalizar($sku, $preservarCeros);
}

/**
 * Función global para obtener candidatos de búsqueda
 */
function obtenerCandidatosBusqueda($sku) {
    $normalizado = normalizarSKU($sku);
    return NormalizadorSkusV2Corregido::extraerCandidatosPadre($normalizado);
}

/**
 * Probar integración
 */
function probarIntegracionNormalizador() {
    echo "🔧 PRUEBA INTEGRACIÓN NORMALIZADOR\n";
    echo str_repeat("=", 40) . "\n\n";
    
    $skusTest = ['00105', '060470011EZA', '00A105'];
    
    foreach ($skusTest as $sku) {
        $norm = normalizarSKU($sku);
        $candidatos = obtenerCandidatosBusqueda($sku);
        
        echo "SKU: $sku\n";
        echo "Normalizado: $norm\n";
        echo "Candidatos: " . implode(', ', $candidatos) . "\n\n";
    }
    
    echo "✅ Integración completada\n";
}

// Si se ejecuta directamente
if (isset($argv[0]) && basename($argv[0]) == basename(__FILE__)) {
    probarIntegracionNormalizador();
}