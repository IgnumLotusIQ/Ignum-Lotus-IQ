<?php
// prueba_codigos.php - Prueba simple

echo "🧪 PRUEBA DE NORMALIZACIÓN\n";
echo "=========================\n\n";

$codigos = ['1426056', '1225056', '7010021100', '033001.0001.000', '000861', 'A0102912'];

foreach ($codigos as $codigo) {
    echo "Código: $codigo\n";
    
    // Probar diferentes normalizaciones
    $original = strtoupper(trim($codigo));
    echo "  Original: $original\n";
    
    // Versión sin ceros iniciales
    if (preg_match('/^0+(\d+)/', $codigo, $match)) {
        echo "  Sin ceros: {$match[1]}\n";
    }
    
    // Si tiene puntos
    if (strpos($codigo, '.') !== false) {
        $conPuntos = preg_replace('/[-\/_ ]/', '.', $original);
        echo "  Puntos unificados: $conPuntos\n";
    }
    
    echo "\n";
}

echo "✅ Listo\n";
?>