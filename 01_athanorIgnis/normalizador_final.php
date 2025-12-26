<?php
class NormalizadorFinal {
    public static function normalizar($sku) {
        if (empty($sku)) return '';
        $normalizado = strtoupper(trim($sku));
        
        // Si es solo n?meros, preservar todo
        if (preg_match('/^[0-9\.]+$/', $normalizado)) {
            return $normalizado;
        }
        
        return preg_replace('/[-\/_ ]/', '.', $normalizado);
    }
    
    public static function probar() {
        echo "? NORMALIZADOR FINAL\n";
        $tests = ['00105', '060470011EZA', '00A105'];
        foreach ($tests as $sku) {
            echo $sku . ' ? ' . self::normalizar($sku) . PHP_EOL;
        }
    }
}

NormalizadorFinal::probar();
?>
