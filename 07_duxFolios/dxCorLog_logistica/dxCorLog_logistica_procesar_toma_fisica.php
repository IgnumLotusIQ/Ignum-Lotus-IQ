<?php
// dxCorLog_logistica_procesar_toma_fisica.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos']);
    exit();
}

try {
    // Simulación hasta que BD esté lista
    $respuesta = [
        'success' => true,
        'message' => 'Toma física recibida (modo simulación)',
        'id_toma' => rand(1000, 9999),
        'estadisticas' => $data['estadisticas'] ?? [],
        'timestamp' => date('Y-m-d H:i:s'),
        'nota' => 'Backend real se conectará a SQLite próximamente'
    ];
    
    echo json_encode($respuesta);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
