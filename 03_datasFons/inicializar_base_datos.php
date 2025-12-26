<?php
// inicializar_base_datos.php
echo "Inicializando base de datos SQLite...\n";

try {
    $db = new SQLite3('inventario.db');
    
    // Tabla de productos
    $db->exec("
        CREATE TABLE IF NOT EXISTS productos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            codigo_barras TEXT UNIQUE NOT NULL,
            nombre TEXT NOT NULL,
            categoria TEXT,
            cantidad INTEGER DEFAULT 0,
            ubicacion TEXT,
            fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Tabla de toma física
    $db->exec("
        CREATE TABLE IF NOT EXISTS toma_fisica (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            total_productos INTEGER,
            coincidencias INTEGER,
            diferencias INTEGER,
            usuario TEXT
        )
    ");
    
    // Insertar datos de ejemplo
    $stmt = $db->prepare("
        INSERT OR IGNORE INTO productos 
        (codigo_barras, nombre, categoria, cantidad, ubicacion) 
        VALUES 
        (:codigo, :nombre, :categoria, :cantidad, :ubicacion)
    ");
    
    $productos = [
        ['7501001234567', 'Leche Entera 1L', 'Lácteos', 150, 'A1-B2-C3'],
        ['7501001234568', 'Huevo Blanco 18pz', 'Huevos', 85, 'B3-C1-D2'],
        ['7501001234569', 'Pan Integral 500g', 'Panadería', 42, 'C2-A3-B1'],
        ['7501001234570', 'Manzana Roja kg', 'Frutas', 120, 'D4-E1-F2'],
        ['7501001234571', 'Arroz 1kg', 'Abarrotes', 65, 'E3-F4-G1']
    ];
    
    foreach ($productos as $p) {
        $stmt->bindValue(':codigo', $p[0]);
        $stmt->bindValue(':nombre', $p[1]);
        $stmt->bindValue(':categoria', $p[2]);
        $stmt->bindValue(':cantidad', $p[3]);
        $stmt->bindValue(':ubicacion', $p[4]);
        $stmt->execute();
    }
    
    echo "✅ Base de datos creada:\n";
    echo "   - Tabla 'productos' (5 registros)\n";
    echo "   - Tabla 'toma_fisica'\n";
    echo "   - Archivo: inventario.db\n";
    
    $db->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
