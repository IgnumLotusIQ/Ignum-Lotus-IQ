<?php
// athanorIgnis_normalizador_skus_V2_corregido.php
// Algoritmo maestro de normalización - PRESERVA CEROS CORRECTAMENTE

class NormalizadorSkusV2Corregido {

    /**
     * FASE 1: Normalización INTELIGENTE de un SKU
     * - Preserva ceros a la izquierda cuando son parte del código
     * - Casos especiales como "060470011EZA" mantienen el cero inicial
     */
    public static function normalizar($sku, $preservarCeros = true) {
        if (empty($sku)) return '';

        // 1. Limpieza básica
        $normalizado = strtoupper(trim($sku));

        // 2. Unificar separadores
        $normalizado = preg_replace('/[-\/_ ]/', '.', $normalizado);

        if ($preservarCeros) {
            // 3A. CASO ESPECIAL: Si empieza con dígitos (incluyendo ceros) seguidos de letras
            // Ej: "060470011EZA" → "060470011EZA" (PRESERVAR TODO)
            // Ej: "00A105" → "00A105" (PRESERVAR TODO)
            // Ej: "00105" → "00105" (PRESERVAR TODO)
            
            // Si el string completo contiene solo números: preservar todos los caracteres
            if (preg_match('/^[0-9\.]+$/', $normalizado)) {
                return $normalizado; // "00105" → "00105", "001.005" → "001.005"
            }
            
            // Si contiene letras en cualquier parte, analizar más cuidadosamente
            // REGLA PRINCIPAL: NO eliminar ceros iniciales del string completo
            // Solo eliminar ceros de segmentos individuales si es necesario
            
            // Dividir por puntos y procesar cada segmento
            $segmentos = explode('.', $normalizado);
            $resultado = [];
            
            foreach ($segmentos as $segmento) {
                // Si el segmento es solo números y tiene ceros iniciales
                if (preg_match('/^0+([1-9][0-9]*)$/', $segmento, $matches)) {
                    // Ej: "00105" en segmento → "105" (solo si es segmento independiente)
                    // Pero si es el PRIMER segmento y el SKU tiene letras después, preservar
                    if (count($resultado) === 0 && preg_match('/[A-Z]/', $normalizado)) {
                        // Primer segmento y el SKU contiene letras → posiblemente importante
                        $resultado[] = $segmento; // Preservar
                    } else {
                        $resultado[] = $matches[1]; // Eliminar ceros iniciales
                    }
                } else {
                    $resultado[] = $segmento; // Preservar tal cual
                }
            }
            
            $normalizado = implode('.', $resultado);
        } else {
            // 3B. Modo antiguo (eliminar todos ceros a izquierda)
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
        
        // Candidato 2: Versión sin ceros iniciales del PRIMER segmento
        $segmentos = explode('.', $skuNormalizado);
        if (preg_match('/^0+(\d+)/', $segmentos[0], $matches)) {
            $sinCeros = $matches[1];
            if (count($segmentos) > 1) {
                $sinCeros .= '.' . implode('.', array_slice($segmentos, 1));
            }
            $candidatos[] = $sinCeros;
        }
        
        // Candidato 3: Eliminar últimos segmentos (jerarquía)
        if (count($segmentos) > 1) {
            for ($i = count($segmentos) - 1; $i > 0; $i--) {
                $candidatos[] = implode('.', array_slice($segmentos, 0, $i));
            }
        }
        
        // Candidato 4: Solo la parte numérica si existe
        if (preg_match('/\d+/', $skuNormalizado, $matches)) {
            $candidatos[] = $matches[0];
        }
        
        // Eliminar duplicados y vacíos
        $candidatos = array_unique(array_filter($candidatos));
        
        return array_values($candidatos);
    }

    /**
     * PRUEBA COMPLETA con SKUs reales
     */
    public static function probar() {
        $skusPrueba = [
            '00105',           // Solo números con ceros
            '105',             // Solo números sin ceros
            '060470011EZA',    // Números con ceros iniciales + letras (CASO CRÍTICO)
            '00A105',          // Ceros + letra + números
            '5624R164',        // Mixto sin ceros iniciales
            '666601374P',      // Números largos + letra final
            'S.01.010',        // Con puntos
            '00105-C',         // Con guión
            'A00105',          // Letra inicial + números con ceros
            '9092500003',      // Solo números largos
        ];

        echo "=============================================\n";
        echo "   PRUEBA NORMALIZADOR V2 CORREGIDO\n";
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
    NormalizadorSkusV2Corregido::probar();
}