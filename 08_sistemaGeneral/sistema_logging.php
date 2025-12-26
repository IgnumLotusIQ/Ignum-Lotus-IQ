<?php
// sistema_logging.php
// Sistema centralizado de registro de eventos

class LoggerSistema {
    private static $rutaLogs;
    
    public static function inicializar($ruta = null) {
        if ($ruta === null) {
            self::$rutaLogs = dirname(__DIR__) . '/08_sistemaGeneral/logs/';
        } else {
            self::$rutaLogs = $ruta;
        }
        
        // Crear directorio de logs si no existe
        if (!is_dir(self::$rutaLogs)) {
            mkdir(self::$rutaLogs, 0755, true);
        }
    }
    
    public static function registrar($mensaje, $tipo = 'INFO', $modulo = 'SISTEMA') {
        self::inicializar();
        
        $fecha = date('Y-m-d H:i:s');
        $archivoLog = self::$rutaLogs . 'sistema_' . date('Y-m-d') . '.log';
        
        $linea = "[$fecha] [$tipo] [$modulo] $mensaje" . PHP_EOL;
        
        file_put_contents($archivoLog, $linea, FILE_APPEND | LOCK_EX);
        
        // También mostrar en consola si está en desarrollo
        if (php_sapi_name() === 'cli') {
            echo $linea;
        }
    }
    
    // Métodos rápidos
    public static function info($mensaje, $modulo = 'SISTEMA') {
        self::registrar($mensaje, 'INFO', $modulo);
    }
    
    public static function error($mensaje, $modulo = 'SISTEMA') {
        self::registrar($mensaje, 'ERROR', $modulo);
    }
    
    public static function warning($mensaje, $modulo = 'SISTEMA') {
        self::registrar($mensaje, 'WARNING', $modulo);
    }
    
    public static function debug($mensaje, $modulo = 'SISTEMA') {
        self::registrar($mensaje, 'DEBUG', $modulo);
    }
    
    // Registrar eventos de toma física
    public static function logTomaFisica($evento, $idToma = null, $detalles = []) {
        $mensaje = "Toma Física";
        if ($idToma) {
            $mensaje .= " ID: $idToma";
        }
        $mensaje .= " - $evento";
        
        if (!empty($detalles)) {
            $mensaje .= " | " . json_encode($detalles);
        }
        
        self::registrar($mensaje, 'INFO', 'TOMA_FISICA');
    }
}

// Función helper global
function logSistema($mensaje, $tipo = 'INFO', $modulo = 'SISTEMA') {
    LoggerSistema::registrar($mensaje, $tipo, $modulo);
}

// Prueba inicial
LoggerSistema::info('Sistema de logging inicializado');
?>
