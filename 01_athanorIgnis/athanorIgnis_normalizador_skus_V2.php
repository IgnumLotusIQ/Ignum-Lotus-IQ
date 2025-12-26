<?php
// athanorIgnis_normalizador_skus_V2.php
// Algoritmo maestro de normalización - PRESERVA CEROS cuando son significativos

class NormalizadorSkusV2 {

    /**
     * FASE 1: Normalización INTELIGENTE de un SKU
     * - Preserva ceros a la izquierda cuando son parte del código
     * - Elimina ceros solo cuando no son significativos
     */
    public static function normalizar($sku, $preservarCeros = true) {
        if (empty($sku)) return '';

        // 1. Limpieza básica
        $normalizado = strtoupper(trim($sku));

        // 2. Unificar separadores
        $normalizado = preg_replace('/[-\/_ ]/', '.', $normalizado);

        if ($preservarCeros) {
            // 3A. NUEVA LÓGICA: Analizar si los ceros son significativos
            // Si el SKU es SOLO NÚMEROS: preservar todos los ceros
            if (preg_match('/^\d+(\.\d+)*$/', $normalizado)) {
                // Solo números con puntos: "00105" → "00105", "001.005" → "001.005"
                return $normalizado;
            }
            
            // 3B. Para SKUs mixtos (letras y números), preservar ceros iniciales de segmentos
            // Ej: "00A105" → "00A105", "A00105" → "A00105"
            // Solo eliminamos ceros si son puramente numéricos al inicio
            $normalizado = preg_replace_callback('/(^|\.)(0+)([1-9])/', function($matches) {
                // Solo eliminar ceros si van seguidos de dígito 1-9
                return $matches[1] . $matches[3];
            }, $normalizado);
        } else {
            // 3C. Modo antiguo (eliminar todos ceros a izquierda)
            $normalizado = preg_replace_callback('/(^|\.)0+(\d+)/', function($matches) {
                return $matches[1] . ltrim($matches[2], '0');
            }, $normalizado);
        }

        // 4. Caso especial: si quedó vacío, restaurar un cero
        if ($normalizado === '' || $normalizado === '.') {
            $normalizado = '0';
        }

        return $normalizado;
    }

    /**
     * Genera candidatos para búsqueda (con y sin ceros)
     */
    public static function extraerCandidatosPadre($skuNormalizado) {
        $candidatos = [];
        
        // Candidato 1: El SKU tal cual
        $candidatos[] = $skuNormalizado;
        
        // Candidato 2: Versión sin ceros iniciales (si los tiene)
        if (preg_match('/^0+(\d+)/', $skuNormalizado, $matches)) {
            $candidatos[] = $matches[1];
        }
        
        // Candidato 3: Eliminar últimos segmentos (jerarquía)
        $segmentos = explode('.', $skuNormalizado);
        if (count($segmentos) > 1) {
            for ($i = count($segmentos) - 1; $i > 0; $i--) {
                $candidatos[] = implode('.', array_slice($segmentos, 0, $i));
            }
        }
        
        // Eliminar duplicados y vacíos
        $candidatos = array_unique(array_filter($candidatos));
        
        return array_values($candidatos);
    }

    /**
     * PRUEBA RÁPIDA
     */
    public static function probar() {
        $skusPrueba = [
            '00105',    // Solo números → debe preservar ceros
            '105',      // Sin ceros
            '00A105',   // Alfanumérico con ceros → preservar
            '00105-C',  // Con separador
            '0105B',    // Números seguidos de letra
            'A00105',   // Letra seguida de números
        ];

        echo "=============================================\n";
        echo "   PRUEBA NORMALIZADOR V2 (CON CEROS)\n";
        echo "=============================================\n\n";

        foreach ($skusPrueba as $sku) {
            $normalizado = self::normalizar($sku);
            $candidatos = self::extraerCandidatosPadre($normalizado);

            echo "Original:   $sku\n";
            echo "Normalizado: $normalizado\n";
            echo "Candidatos:  " . implode(', ', $candidatos) . "\n";
            echo "---\n";
        }
    }
}

// Si se ejecuta directamente, hacer prueba
if (isset($argv[0]) && basename($argv[0]) == basename(__FILE__)) {
    NormalizadorSkusV2::probar();
}