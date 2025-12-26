<?php
/**
 * NORMALIZADOR INTELIGENTE IGNUM LOTUS IQ
 * Versión final que:
 * 1. Preserva ceros en códigos con formato (S.01.010 → S.01.010)
 * 2. Elimina ceros solo en números puros (00105 → 105 para búsqueda)
 * 3. Genera candidatos para búsqueda flexible
 */

class NormalizadorInteligente {
    
    /**
     * Normalización principal - PRESERVA estructura de códigos
     */
    public static function normalizar($sku, $modo = 'preservar') {
        if (empty($sku)) return '';
        
        $normalizado = strtoupper(trim($sku));
        
        // Unificar separadores (guión, slash, espacio, underscore → punto)
        $normalizado = preg_replace('/[-\/_ ]/', '.', $normalizado);
        
        if ($modo === 'preservar') {
            // MODO PRESERVAR: Mantiene estructura original
            // Ideal para almacenamiento y búsqueda exacta
            
            // Solo limpiar si es número puro sin letras
            if (preg_match('/^[0-9\.]+$/', $normalizado)) {
                // Es solo números con puntos
                return $normalizado; // "001.005" → "001.005"
            }
            
            // Para códigos con letras, preservar todo
            return $normalizado; // "S.01.010" → "S.01.010"
            
        } else {
            // MODO COMPACTO: Para búsqueda flexible
            // Elimina ceros no significativos de segmentos numéricos
            
            $segmentos = explode('.', $normalizado);
            $resultado = [];
            
            foreach ($segmentos as $segmento) {
                if (preg_match('/^0+([1-9][0-9]*)$/', $segmento, $matches)) {
                    $resultado[] = $matches[1]; // Eliminar ceros iniciales
                } else {
                    $resultado[] = $segmento; // Preservar
                }
            }
            
            return implode('.', $resultado); // "S.01.010" → "S.1.10"
        }
    }
    
    /**
     * Genera TODOS los candidatos posibles para búsqueda
     */
    public static function generarCandidatosBusqueda($sku) {
        $candidatos = [];
        
        // 1. Versión exacta (preservando todo)
        $candidatos[] = self::normalizar($sku, 'preservar');
        
        // 2. Versión compacta (sin ceros no significativos)
        $compacto = self::normalizar($sku, 'compacto');
        if ($compacto !== $candidatos[0]) {
            $candidatos[] = $compacto;
        }
        
        // 3. Versión solo números (si existe)
        if (preg_match_all('/\d+/', $sku, $matches)) {
            foreach ($matches[0] as $numero) {
                $candidatos[] = ltrim($numero, '0'); // Sin ceros iniciales
                $candidatos[] = $numero; // Con ceros
            }
        }
        
        // 4. Partes del código (jerarquía)
        $segmentos = explode('.', self::normalizar($sku, 'preservar'));
        if (count($segmentos) > 1) {
            for ($i = 1; $i < count($segmentos); $i++) {
                $candidatos[] = implode('.', array_slice($segmentos, 0, $i));
            }
        }
        
        // Limpiar y ordenar
        $candidatos = array_unique(array_filter($candidatos));
        sort($candidatos);
        
        return $candidatos;
    }
    
    /**
     * PRUEBA COMPLETA DEL SISTEMA
     */
    public static function probarSistemaCompleto() {
        echo "🎯 NORMALIZADOR INTELIGENTE - SISTEMA COMPLETO\n";
        echo "=============================================\n\n";
        
        $skusPrueba = [
            'S.01.010',      // Código con formato → preservar
            '00105',         // Número puro → opciones
            '060470011EZA',  // Números + letras → preservar ceros
            '00A105',        // Ceros + letra → preservar
            '5624R164',      // Mixto simple
            'S.001.100',     // Código con ceros
            '00.01.001',     // Numérico con puntos
        ];
        
        foreach ($skusPrueba as $sku) {
            $preservado = self::normalizar($sku, 'preservar');
            $compacto = self::normalizar($sku, 'compacto');
            $candidatos = self::generarCandidatosBusqueda($sku);
            
            echo "SKU: \"$sku\"\n";
            echo "  📍 Almacenado: \"$preservado\"\n";
            
            if ($preservado !== $compacto) {
                echo "  🔍 Búsqueda:    \"$compacto\"\n";
            }
            
            echo "  🎯 Candidatos: " . implode(', ', $candidatos) . "\n";
            
            // Recomendación
            if ($preservado === $compacto) {
                echo "  💡 Sin normalización necesaria\n";
            } else {
                echo "  💡 Búsqueda flexible habilitada\n";
            }
            
            echo "\n";
        }
        
        echo "✅ SISTEMA LISTO:\n";
        echo "- Almacena: formato original preservado\n";
        echo "- Busca: múltiples variantes automáticamente\n";
        echo "- Ceros: preservados cuando son significativos\n";
    }
}

// Ejecutar prueba si se llama directamente
if (isset($argv[0]) && basename($argv[0]) == basename(__FILE__)) {
    NormalizadorInteligente::probarSistemaCompleto();
}
?>