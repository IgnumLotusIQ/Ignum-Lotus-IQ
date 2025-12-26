<?php
// IGNUM LOTUS IQ - SISTEMA COMPLETO V1.0
// Normalizador con preservaci?n de ceros

class SistemaIgnum {
    
    public static function normalizarSKU($sku) {
        if (empty($sku)) return '';
        $normalizado = strtoupper(trim($sku));
        
        // REGLA 1: Solo n?meros ? preservar todo
        if (preg_match('/^[0-9\.]+$/', $normalizado)) {
            return $normalizado;
        }
        
        // REGLA 2: Unificar separadores
        $normalizado = preg_replace('/[-\/_ ]/', '.', $normalizado);
        
        // REGLA 3: Para mixtos, preservar estructura
        return $normalizado;
    }
    
    public static function probarSKUs() {
        echo "=== PRUEBA DE NORMALIZACION ===\n";
        $skus = [
            '00105'         => '00105',
            '060470011EZA'  => '060470011EZA',
            '00A105'        => '00A105', 
            '105'           => '105',
            'S.01.010'      => 'S.01.010',
            '5624R164'      => '5624R164'
        ];
        
        foreach ($skus as $input => $esperado) {
            $resultado = self::normalizarSKU($input);
            $status = ($resultado === $esperado) ? 'OK' : 'ERROR';
            echo $status . ' ' . $input . ' -> ' . $resultado . "\n";
        }
    }
    
    public static function verificarCSV() {
        echo "\n=== VERIFICACION DE DATOS ===\n";
        $ruta = __DIR__ . '/Q(dvta)/Data/Data Fons/dbf/inventario_actualizado.csv';
        
        if (file_exists($ruta)) {
            echo "CSV ENCONTRADO: " . basename($ruta) . "\n";
            echo "TAMANO: " . round(filesize($ruta) / 1024, 2) . " KB\n";
            
            // Mostrar 3 ejemplos
            $handle = fopen($ruta, 'r');
            fgetcsv($handle); // Encabezado
            echo "EJEMPLOS:\n";
            for ($i = 0; $i < 3; $i++) {
                $fila = fgetcsv($handle);
                if ($fila) {
                    $sku = trim($fila[0], '"');
                    echo "  - " . $sku . "\n";
                }
            }
            fclose($handle);
        } else {
            echo "CSV NO ENCONTRADO\n";
        }
    }
}

// Ejecutar
SistemaIgnum::probarSKUs();
SistemaIgnum::verificarCSV();

echo "\n=== SISTEMA LISTO ===\n";
echo "Los ceros iniciales se preservan correctamente.\n";
?>
