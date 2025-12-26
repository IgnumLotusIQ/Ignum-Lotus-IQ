<?php
// athanorIgnis_normalizador_skus.php
// Algoritmo maestro de normalización y depuración de SKUs

class NormalizadorSkus {
    
    /**
     * FASE 1: Normalización completa de un SKU
     */
    public static function normalizar($sku) {
        if (empty($sku)) return '';
        
        // 1. Limpieza básica
        $normalizado = strtoupper(trim($sku));
        
        // 2. Unificar separadores (guión, punto, slash, espacio)
        $normalizado = preg_replace('/[-\/_ ]/', '.', $normalizado);
        
        // 3. Eliminar ceros a la izquierda de segmentos numéricos
        // Ej: 00105 → 105, 033.001 → 33.1, 000 → 0
        $normalizado = preg_replace_callback('/(^|\.)0+(\d+)/', function($matches) {
            // Preservar el separador (o inicio) + número sin ceros izquierda
            return $matches[1] . ltrim($matches[2], '0');
        }, $normalizado);
        
        // 4. Caso especial: si quedó vacío por solo ceros, restaurar un cero
        if ($normalizado === '' || $normalizado === '.') {
            $normalizado = '0';
        }
        
        // 5. Limpiar puntos duplicados consecutivos
        $normalizado = preg_replace('/\.+/', '.', $normalizado);
        
        // 6. Eliminar punto final si existe
        $normalizado = rtrim($normalizado, '.');
        
        return $normalizado;
    }
    
    /**
     * Compara si dos SKUs son equivalentes después de normalización
     */
    public static function sonEquivalentes($sku1, $sku2) {
        return self::normalizar($sku1) === self::normalizar($sku2);
    }
    
    /**
     * FASE 2: Extraer candidatos a SKU padre
     * Devuelve múltiples estrategias para análisis posterior
     */
    public static function extraerCandidatosPadre($skuNormalizado) {
        $candidatos = [];
        
        // Estrategia A: SKU completo normalizado (caso base)
        $candidatos['completo'] = $skuNormalizado;
        
        // Estrategia B: Solo parte numérica inicial
        preg_match('/^(\d+)/', $skuNormalizado, $match);
        $candidatos['numerico_inicial'] = $match[1] ?? null;
        
        // Estrategia C: Sin sufijos alfabéticos finales
        $sinSufijo = preg_replace('/[A-Z]+$/', '', $skuNormalizado);
        if ($sinSufijo !== $skuNormalizado) {
            $candidatos['sin_sufijo_alfabetico'] = $sinSufijo;
        }
        
        // Estrategia D: Segmentos por separadores
        $segmentos = explode('.', $skuNormalizado);
        if (count($segmentos) > 1) {
            // Primeros N segmentos
            $candidatos['primer_segmento'] = $segmentos[0];
            $candidatos['primeros_2_segmentos'] = implode('.', array_slice($segmentos, 0, 2));
            $candidatos['primeros_3_segmentos'] = implode('.', array_slice($segmentos, 0, 3));
            
            // Sin el último segmento
            $candidatos['sin_ultimo_segmento'] = implode('.', array_slice($segmentos, 0, -1));
        }
        
        // Estrategia E: Patrones comunes (ej: XX-XXX-XXX)
        if (preg_match('/^(\d{2,5})(\d{3})(\d{3})/', $skuNormalizado, $match)) {
            $candidatos['patron_2_3_3'] = $match[1]; // Primer grupo
        }
        
        // Filtrar valores nulos/vacíos y eliminar duplicados
        $candidatos = array_filter($candidatos, function($valor) {
            return !empty($valor) && $valor !== '';
        });
        
        return array_unique($candidatos);
    }
    
    /**
     * Analiza un conjunto de SKUs y sugiere relaciones padre-hijo
     */
    public static function analizarConjunto($skus) {
        $resultados = [];
        
        foreach ($skus as $skuOriginal) {
            $normalizado = self::normalizar($skuOriginal);
            $candidatos = self::extraerCandidatosPadre($normalizado);
            
            $resultados[$skuOriginal] = [
                'original' => $skuOriginal,
                'normalizado' => $normalizado,
                'candidatos_padre' => $candidatos,
                'segmentos' => explode('.', $normalizado),
                'longitud' => strlen($normalizado)
            ];
        }
        
        return $resultados;
    }
    
    /**
     * Genera reporte de análisis
     */
    public static function generarReporte($skus) {
        $analisis = self::analizarConjunto($skus);
        
        $reporte = [
            'total_skus' => count($skus),
            'skus_normalizados' => [],
            'candidatos_frecuentes' => [],
            'estadisticas_segmentos' => [],
            'ejemplos' => array_slice($analisis, 0, 5) // Primeros 5
        ];
        
        // Contar candidatos frecuentes
        $frecuenciaCandidatos = [];
        foreach ($analisis as $item) {
            foreach ($item['candidatos_padre'] as $candidato) {
                $frecuenciaCandidatos[$candidato] = ($frecuenciaCandidatos[$candidato] ?? 0) + 1;
            }
        }
        
        arsort($frecuenciaCandidatos);
        $reporte['candidatos_frecuentes'] = array_slice($frecuenciaCandidatos, 0, 10);
        
        return $reporte;
    }
}

// Función de prueba rápida
if (isset($argv[0]) && basename($argv[0]) === basename(__FILE__)) {
    $skusPrueba = [
        '00105',
        '105',
        '033001-0025/000',
        '033001.0025.000',
        '1426056',
        '1426056M',
        '1426056XX',
        '105A',
        '0105B',
        '00105-C'
    ];
    
    echo "=============================================\n";
    echo "   PRUEBA NORMALIZADOR SKUs\n";
    echo "=============================================\n\n";
    
    foreach ($skusPrueba as $sku) {
        $normalizado = NormalizadorSkus::normalizar($sku);
        $candidatos = NormalizadorSkus::extraerCandidatosPadre($normalizado);
        
        echo "Original: $sku\n";
        echo "Normalizado: $normalizado\n";
        echo "Candidatos padre: " . implode(', ', $candidatos) . "\n";
        echo "---\n";
    }
    
    echo "\nReporte completo:\n";
    $reporte = NormalizadorSkus::generarReporte($skusPrueba);
    echo "Total SKUs: " . $reporte['total_skus'] . "\n";
    echo "Candidatos más frecuentes:\n";
    foreach ($reporte['candidatos_frecuentes'] as $candidato => $frecuencia) {
        echo "  $candidato: $frecuencia veces\n";
    }
}
?>

