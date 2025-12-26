<?php
// axCorInv_inventario_buscar_producto.php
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
$codigo = $data['codigo_barras'] ?? '';

if (empty($codigo)) {
    http_response_code(400);
    echo json_encode(['error' => 'Código de barras requerido']);
    exit();
}

// Simulación de búsqueda
$productosDemo = [
    '7501001234567' => [
        'codigo_barras' => '7501001234567',
        'nombre' => 'Leche Entera 1L',
        'cantidad_sistema' => 150,
        'ubicacion' => 'A1-B2-C3',
        'categoria' => 'Lácteos',
        'precio' => 25.50
    ],
    '7501001234568' => [
        'codigo_barras' => '7501001234568',
        'nombre' => 'Huevo Blanco 18pz',
        'cantidad_sistema' => 85,
        'ubicacion' => 'B3-C1-D2',
        'categoria' => 'Huevos',
        'precio' => 45.00
    ],
    '7501001234569' => [
        'codigo_barras' => '7501001234569',
        'nombre' => 'Pan Integral 500g',
        'cantidad_sistema' => 42,
        'ubicacion' => 'C2-A3-B1',
        'categoria' => 'Panadería',
        'precio' => 32.75
    ]
];

if (isset($productosDemo[$codigo])) {
    echo json_encode([
        'success' => true,
        'producto' => $productosDemo[$codigo],
        'algoritmo' => 'busqueda_exacta_simulada'
    ]);
} else {
    echo json_encode([
        'success' => true,
        'producto' => [
            'codigo_barras' => $codigo,
            'nombre' => 'PRODUCTO NO ENCONTRADO',
            'cantidad_sistema' => 0,
            'ubicacion' => 'NO REGISTRADO',
            'categoria' => 'DESCONOCIDO',
            'precio' => 0,
            'nota' => 'Producto temporal para toma física'
        ],
        'algoritmo' => 'creacion_temporal',
        'advertencia' => 'Producto no existe en sistema demo'
    ]);
}
?>
