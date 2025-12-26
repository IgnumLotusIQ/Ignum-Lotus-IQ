<?php
// sistema_configuracion.php
// Configuración central del sistema Ignum Lotus IQ

class ConfiguracionSistema {
    // Versión del sistema
    const VERSION = 'v5.4.07.01D';
    const VERSION_CODIGO = '5.4.07.01D';
    
    // Rutas del sistema
    public static function obtenerRutas() {
        return [
            'raiz' => dirname(__DIR__),
            'datasFons' => dirname(__DIR__) . '/03_datasFons/',
            'duxFolios' => dirname(__DIR__) . '/07_duxFolios/',
            'axisCor' => dirname(__DIR__) . '/05_axisCor/',
            'sistemaGeneral' => dirname(__DIR__) . '/08_sistemaGeneral/'
        ];
    }
    
    // Base de datos
    public static function obtenerConfigDB() {
        return [
            'tipo' => 'sqlite',
            'ruta' => dirname(__DIR__) . '/03_datasFons/inventario.db',
            'charset' => 'utf8'
        ];
    }
    
    // Módulos activos
    public static function obtenerModulosActivos() {
        return [
            'dxCorLog_logistica' => true,
            'axCorInv_inventario' => true,
            'dashVixio_reportes' => false,  // Pendiente
            'datasPons_externas' => false   // Para integración DBF
        ];
    }
    
    // Configuración de toma física
    public static function obtenerConfigTomaFisica() {
        return [
            'modo' => 'desarrollo',  // desarrollo, produccion
            'max_productos_por_toma' => 1000,
            'exportar_csv' => true,
            'exportar_pdf' => false
        ];
    }
}

// Función para cargar configuración rápidamente
function cargarConfiguracion($seccion = '') {
    if ($seccion === 'rutas') {
        return ConfiguracionSistema::obtenerRutas();
    } elseif ($seccion === 'database') {
        return ConfiguracionSistema::obtenerConfigDB();
    } elseif ($seccion === 'modulos') {
        return ConfiguracionSistema::obtenerModulosActivos();
    } elseif ($seccion === 'toma_fisica') {
        return ConfiguracionSistema::obtenerConfigTomaFisica();
    }
    
    return [
        'version' => ConfiguracionSistema::VERSION,
        'rutas' => ConfiguracionSistema::obtenerRutas(),
        'database' => ConfiguracionSistema::obtenerConfigDB(),
        'modulos' => ConfiguracionSistema::obtenerModulosActivos()
    ];
}

// Solo para pruebas
if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    header('Content-Type: application/json');
    echo json_encode(cargarConfiguracion(), JSON_PRETTY_PRINT);
}
?>
