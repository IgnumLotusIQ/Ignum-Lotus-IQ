<?php
// servidor_desarrollo.php
// Servidor PHP embebido para desarrollo local

require_once 'sistema_configuracion.php';
require_once 'sistema_logging.php';

$config = cargarConfiguracion();
$puerto = 8080;
$rutaRaiz = $config['rutas']['raiz'];

echo "=============================================\n";
echo "   SERVIDOR DESARROLLO IGNUM LOTUS IQ\n";
echo "=============================================\n\n";

echo "📍 Ruta raíz: $rutaRaiz\n";
echo "🌐 URL local: http://localhost:$puerto\n";
echo "🎯 Interfaz Toma Física: http://localhost:$puerto/07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_interfaz_captura.html\n";
echo "⚙️  APIs disponibles:\n";
echo "   - http://localhost:$puerto/05_axisCor/axCorInv_inventario/axCorInv_inventario_buscar_producto.php\n";
echo "   - http://localhost:$puerto/07_duxFolios/dxCorLog_logistica/dxCorLog_logistica_procesar_toma_fisica.php\n";
echo "   - http://localhost:$puerto/04_datasPons/dxCorInv_dbf/dxCorInv_dbf_estado.php\n";
echo "\n🔄 Iniciando servidor PHP... (Ctrl+C para detener)\n";
echo "=============================================\n";

LoggerSistema::info("Iniciando servidor desarrollo en puerto $puerto");

// Ejecutar servidor PHP embebido
system("php -S localhost:$puerto -t \"$rutaRaiz\"");
?>
