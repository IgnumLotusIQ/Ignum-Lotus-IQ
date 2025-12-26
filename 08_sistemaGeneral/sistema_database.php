<?php
// sistema_database.php
// Utilidades para manejo de base de datos SQLite

class DatabaseHelper {
    private static $instancia = null;
    private $db;
    
    private function __construct() {
        $config = cargarConfiguracion('database');
        $this->db = new SQLite3($config['ruta']);
        $this->db->busyTimeout(5000);
        $this->db->exec('PRAGMA journal_mode = WAL;');
    }
    
    public static function obtenerInstancia() {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }
    
    public function ejecutarConsulta($sql, $parametros = []) {
        $stmt = $this->db->prepare($sql);
        
        foreach ($parametros as $clave => $valor) {
            $stmt->bindValue($clave, $valor);
        }
        
        $resultado = $stmt->execute();
        
        if ($resultado === false) {
            throw new Exception("Error en consulta: " . $this->db->lastErrorMsg());
        }
        
        return $resultado;
    }
    
    public function obtenerFila($sql, $parametros = []) {
        $resultado = $this->ejecutarConsulta($sql, $parametros);
        return $resultado->fetchArray(SQLITE3_ASSOC);
    }
    
    public function obtenerTodos($sql, $parametros = []) {
        $resultado = $this->ejecutarConsulta($sql, $parametros);
        $filas = [];
        
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $filas[] = $fila;
        }
        
        return $filas;
    }
    
    public function insertar($tabla, $datos) {
        $campos = implode(', ', array_keys($datos));
        $placeholders = ':' . implode(', :', array_keys($datos));
        
        $sql = "INSERT INTO $tabla ($campos) VALUES ($placeholders)";
        
        $this->ejecutarConsulta($sql, $datos);
        
        return $this->db->lastInsertRowID();
    }
    
    public function actualizar($tabla, $datos, $where) {
        $setParts = [];
        foreach (array_keys($datos) as $campo) {
            $setParts[] = "$campo = :$campo";
        }
        
        $sql = "UPDATE $tabla SET " . implode(', ', $setParts) . " WHERE $where";
        
        return $this->ejecutarConsulta($sql, $datos);
    }
    
    // Método específico para inventario
    public function obtenerProductoPorCodigo($codigoBarras) {
        $sql = "SELECT p.*, i.cantidad as stock_actual, i.ubicacion 
                FROM productos p 
                LEFT JOIN inventario i ON p.id = i.producto_id 
                WHERE p.codigo_barras = :codigo";
        
        return $this->obtenerFila($sql, [':codigo' => $codigoBarras]);
    }
    
    // Método para registrar toma física
    public function registrarTomaFisica($datosToma, $productos) {
        $this->db->exec('BEGIN TRANSACTION');
        
        try {
            // Insertar encabezado de toma
            $idToma = $this->insertar('toma_fisica', $datosToma);
            
            // Insertar productos
            foreach ($productos as $producto) {
                $producto['id_toma'] = $idToma;
                $this->insertar('toma_fisica_detalles', $producto);
            }
            
            $this->db->exec('COMMIT');
            return $idToma;
            
        } catch (Exception $e) {
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }
    
    public function __destruct() {
        if ($this->db) {
            $this->db->close();
        }
    }
}

// Cargar configuración si no está cargada
if (!function_exists('cargarConfiguracion')) {
    require_once 'sistema_configuracion.php';
}
?>
