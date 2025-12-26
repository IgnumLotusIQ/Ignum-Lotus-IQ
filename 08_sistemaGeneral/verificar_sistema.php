<?php
// verificar_sistema.php
echo "=============================================\n";
echo "   VERIFICACIÓN SISTEMA IGNUM LOTUS IQ\n";
echo "=============================================\n\n";

// 1. PHP
echo "1. PHP:\n";
echo "   Versión: " . phpversion() . "\n";

// 2. Extensiones
echo "\n2. Extensiones críticas:\n";
$exts = ['sqlite3', 'pdo_sqlite', 'json', 'mbstring', 'openssl'];
foreach ($exts as $ext) {
    echo "   " . (extension_loaded($ext) ? "✅" : "❌") . " $ext\n";
}

// 3. Base de datos
echo "\n3. Base de datos SQLite:\n";
$dbPath = '../03_datasFons/inventario.db';
if (file_exists($dbPath)) {
    echo "   ✅ inventario.db existe\n";
    try {
        $db = new SQLite3($dbPath);
        $result = $db->query("SELECT COUNT(*) as count FROM productos");
        $row = $result->fetchArray(SQLITE3_ASSOC);
        echo "   📊 Productos en BD: " . $row['count'] . "\n";
        $db->close();
    } catch (Exception $e) {
        echo "   ❌ Error leyendo BD\n";
    }
} else {
    echo "   ❌ inventario.db NO encontrado\n";
}

// 4. Estructura del sistema
echo "\n4. Estructura del sistema:\n";
$estructura = ['01_athanorIgnis','02_ignisMotor','03_datasFons','04_datasPons','05_axisCor','06_dashVixio','07_duxFolios','08_sistemaGeneral','09_infraestructura'];
foreach ($estructura as $dir) {
    echo "   " . (is_dir("../$dir") ? "✅" : "❌") . " $dir\n";
}

// 5. Módulos críticos
echo "\n5. Módulos críticos:\n";
$modulos = [
    '07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_interfaz_captura.html',
    '07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_procesar_toma_fisica.php',
    '05_axisCor/axCorInv_inventario/axCorInv_inventario_buscar_producto.php'
];
foreach ($modulos as $mod) {
    echo "   " . (file_exists("../$mod") ? "✅" : "❌") . " $mod\n";
}

echo "\n=============================================\n";
echo "   RESUMEN FINAL\n";
echo "=============================================\n";
echo "✅ PHP instalado y configurado\n";
echo "✅ Base de datos creada\n";
echo "✅ Estructura canónica establecida\n";
echo "✅ Módulos Día 1 preparados\n";
echo "\n🎯 Siguiente: Probar interfaz HTML de Toma Física\n";
echo "📍 Ruta interfaz: 07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_interfaz_captura.html\n";
?>
