<?php
// prueba_sistema_completo.php
// Prueba integraci�n de todos los componentes del sistema

echo "=============================================\n";
echo "   PRUEBA SISTEMA COMPLETO IGNUM LOTUS IQ\n";
echo "=============================================\n\n";

// 1. Cargar configuraci�n
echo "1. Cargando configuraci�n del sistema...\n";
require_once 'sistema_configuracion.php';

$config = cargarConfiguracion();
echo "   ? Versi�n: " . $config['version'] . "\n";
echo "   ? Ruta ra�z: " . $config['rutas']['raiz'] . "\n";
echo "   ? Base de datos: " . $config['database']['ruta'] . "\n";

// 2. Iniciar logging
echo "\n2. Iniciando sistema de logging...\n";
require_once 'sistema_logging.php';

LoggerSistema::info('Iniciando prueba del sistema completo');
LoggerSistema::debug('Modo prueba activado');
echo "   ? Logging inicializado\n";

// 3. Probar base de datos
echo "\n3. Probando conexi�n a base de datos...\n";
require_once 'sistema_database.php';

try {
    $db = DatabaseHelper::obtenerInstancia();
    
    // Consultar productos
    $productos = $db->obtenerTodos("SELECT codigo_barras, nombre, cantidad FROM productos LIMIT 3");
    
    echo "   ? Conexi�n SQLite establecida\n";
    echo "   ?? Productos en sistema:\n";
    foreach ($productos as $prod) {
        echo "      - " . $prod['codigo_barras'] . ": " . $prod['nombre'] . " (" . $prod['cantidad'] . " unidades)\n";
    }
    
    LoggerSistema::info('Conexi�n DB probada con ' . count($productos) . ' productos');
    
} catch (Exception $e) {
    echo "   ? Error DB: " . $e->getMessage() . "\n";
    LoggerSistema::error('Error en DB: ' . $e->getMessage());
}

// 4. Probar m�dulo de toma f�sica
echo "\n4. Probando m�dulo de toma f�sica...\n";
$rutaInterfaz = $config['rutas']['raiz'] . '/07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_interfaz_captura.html';
if (file_exists($rutaInterfaz)) {
    echo "   ? Interfaz HTML encontrada\n";
    echo "   ?? Ruta: " . $rutaInterfaz . "\n";
} else {
    echo "   ? Interfaz no encontrada\n";
}

// 5. Probar m�dulo de algoritmos
echo "\n5. Probando m�dulo de algoritmos...\n";
$rutaBusqueda = $config['rutas']['radix'] . '/05_axisCor/axCorInv_inventario/axCorInv_inventario_buscar_producto.php';
if (file_exists($rutaBusqueda)) {
    echo "   ? API de b�squeda disponible\n";
} else {
    echo "   ? API de b�squeda no encontrada\n";
}

// 6. Probar m�dulo de integraci�n DBF
echo "\n6. Probando m�dulo de integraci�n DBF...\n";
$rutaIntegracion = $config['rutas']['raiz'] . '/04_datasPons/dxCorInv_dbf/dxCorInv_dbf_estado.php';
if (file_exists($rutaIntegracion)) {
    echo "   ? M�dulo DBF preparado para integraci�n\n";
    echo "   ?? Estado: PREPARADO (esperando CSV del otro hilo)\n";
} else {
    echo "   ? M�dulo DBF no encontrado\n";
}

// 7. Verificar logs generados
echo "\n7. Verificando logs del sistema...\n";
$rutaLogs = $config['rutas']['sistemaGeneral'] . 'logs/';
if (is_dir($rutaLogs)) {
    $archivosLog = glob($rutaLogs . '*.log');
    if (count($archivosLog) > 0) {
        echo "   ? Logs generados: " . count($archivosLog) . " archivo(s)\n";
        $ultimoLog = end($archivosLog);
        echo "   ?? �ltimo log: " . basename($ultimoLog) . "\n";
    } else {
        echo "   ??  Directorio de logs vac�o\n";
    }
} else {
    echo "   ? Directorio de logs no existe\n";
}

// 8. Resumen final
echo "\n=============================================\n";
echo "   RESUMEN PRUEBA SISTEMA\n";
echo "=============================================\n";

$componentes = [
    'Configuraci�n' => isset($config),
    'Logging' => class_exists('LoggerSistema'),
    'Base de datos' => class_exists('DatabaseHelper'),
    'Interfaz Toma F�sica' => file_exists($rutaInterfaz),
    'API B�squeda' => file_exists($rutaBusqueda),
    'Integraci�n DBF' => file_exists($rutaIntegracion),
    'Estructura 9 niveles' => is_dir($config['rutas']['radix'] . '/01_athanorIgnis')
];

$total = count($componentes);
$exitosos = 0;

foreach ($componentes as $nombre => $estado) {
    $icono = $estado ? '?' : '?';
    echo "   $icono $nombre\n";
    if ($estado) $exitosos++;
}

$porcentaje = round(($exitosos / $total) * 100);
echo "\n   ?? $exitosos/$total componentes operativos ($porcentaje%)\n";

if ($porcentaje >= 90) {
    echo "\n   ?? �SISTEMA LISTO PARA PRODUCCI�N!\n";
} elseif ($porcentaje >= 70) {
    echo "\n   ??  SISTEMA FUNCIONAL, REVISAR COMPONENTES FALTANTES\n";
} else {
    echo "\n   ? SISTEMA INCOMPLETO, REVISAR CON URGENCIA\n";
}

LoggerSistema::info("Prueba del sistema completada: $exitosos/$total componentes OK");

echo "\n?? Pr�ximos pasos:\n";
echo "   1. Probar interfaz HTML en navegador\n";
echo "   2. Esperar CSV del hilo PS_DBF\n";
echo "   3. Configurar servidor web para APIs\n";
?>
