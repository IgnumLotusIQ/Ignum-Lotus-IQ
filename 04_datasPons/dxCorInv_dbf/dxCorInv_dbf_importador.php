<?php
// dxCorInv_dbf_importador.php
// Importador de CSV generado por el procesamiento de DBFs

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../../08_sistemaGeneral/sistema_configuracion.php';
require_once '../../08_sistemaGeneral/sistema_logging.php';
require_once '../../08_sistemaGeneral/sistema_database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

try {
    LoggerSistema::info('Iniciando importación de datos DBF');
    
    // Verificar si se subió archivo o viene en JSON
    $datos = json_decode(file_get_contents('php://input'), true);
    
    if (isset($_FILES['archivo_csv'])) {
        // Procesar archivo subido
        $rutaTemp = $_FILES['archivo_csv']['tmp_name'];
        $contenido = file_get_contents($rutaTemp);
    } elseif (isset($datos['contenido_csv'])) {
        // Contenido CSV en JSON
        $contenido = $datos['contenido_csv'];
    } elseif (isset($datos['ruta_archivo'])) {
        // Ruta local al archivo CSV
        $rutaArchivo = $datos['ruta_archivo'];
        if (!file_exists($rutaArchivo)) {
            throw new Exception("Archivo no encontrado: $rutaArchivo");
        }
        $contenido = file_get_contents($rutaArchivo);
    } else {
        throw new Exception("No se proporcionaron datos CSV");
    }
    
    // Procesar CSV
    $lineas = explode("\n", trim($contenido));
    $cabeceras = str_getcsv(array_shift($lineas));
    
    LoggerSistema::info("Importando CSV con " . count($lineas) . " registros");
    
    // Aquí iría la lógica específica de importación
    // Por ahora solo registramos y devolvemos estadísticas
    
    $resultado = [
        'success' => true,
        'message' => 'Importador DBF preparado',
        'estadisticas' => [
            'total_registros' => count($lineas),
            'cabeceras' => $cabeceras,
            'modo' => 'ESPERANDO_CSV_FINAL',
            'nota' => 'Este endpoint está listo para recibir el CSV del otro hilo (PS_DBF)'
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    LoggerSistema::info('Importación DBF preparada', 'dxCorInv_dbf');
    
    echo json_encode($resultado, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    LoggerSistema::error("Error en importador DBF: " . $e->getMessage(), 'dxCorInv_dbf');
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
