<?php 
// CUM SERA - Control de Usuarios M£ltiples con Sistema de Entidades, Roles y Auditor¡a 
session_start(); 
ECHO est  activado.
class CUMSera { 
    // ENTIDADES del sistema (m¢dulos) 
    const ENTIDADES = [ 
        'qdvta_analytics' = Qdvta', 
        'toma_fisica' = F¡sica', 
        'reportes' = de Reportes', 
        'configuracion' = del Sistema', 
        'usuarios' = de Usuarios', 
        'auditoria' = de Sistema' 
    ]; 
ECHO est  activado.
    // ACCIONES posibles por entidad 
    const ACCIONES = [ 
        'ver' =
        'crear' =
        'editar' =
        'eliminar' =
        'exportar' =
        'aprobar' =
    ]; 
ECHO est  activado.
    // MATRIZ DE PERMISOS (Entidad = permitidas) 
    private static \$matrizPermisos = [ 
        'superadmin' =
            'qdvta_analytics' =, 'crear', 'editar', 'eliminar', 'exportar', 'aprobar'], 
            'toma_fisica' =, 'crear', 'editar', 'exportar', 'aprobar'], 
            'reportes' =, 'crear', 'exportar'], 
            'configuracion' =, 'editar'], 
            'usuarios' =, 'crear', 'editar', 'eliminar'], 
            'auditoria' =, 'exportar'] 
        ], 
        'admin' =
            'qdvta_analytics' =, 'crear', 'editar', 'exportar'], 
            'toma_fisica' =, 'crear', 'editar', 'exportar'], 
            'reportes' =, 'crear', 'exportar'], 
            'configuracion' =
            'usuarios' =
            'auditoria' =
        ], 
        'inventario' =
            'qdvta_analytics' =, 'exportar'], 
            'toma_fisica' =, 'crear', 'exportar'], 
            'reportes' =, 'exportar'], 
            'configuracion' =
            'usuarios' =
            'auditoria' =
        ], 
        'auditor' =
            'qdvta_analytics' =, 'exportar'], 
            'toma_fisica' =, 'exportar'], 
            'reportes' =, 'exportar'], 
            'configuracion' =
            'usuarios' =
            'auditoria' =, 'exportar'] 
        ] 
    ]; 
ECHO est  activado.
    // Verificar permiso CUM SERA 
    public static function verificarPermiso(\$entidad, \$accion) { 
        if (!isset(\$_SESSION['usuario'])) { 
            return false; 
        } 
ECHO est  activado.
        \$rol = \$_SESSION['usuario']['rol'] ?? 'invitado'; 
ECHO est  activado.
        // Superadmin tiene todos los permisos 
        if (\$rol === 'superadmin') { 
            return true; 
        } 
ECHO est  activado.
        // Verificar en matriz de permisos 
        if (isset(self::\$matrizPermisos[\$rol][\$entidad])) { 
            return in_array(\$accion, self::\$matrizPermisos[\$rol][\$entidad]); 
        } 
ECHO est  activado.
        return false; 
    } 
ECHO est  activado.
    // Registrar auditor¡a CUM SERA 
    public static function registrarAuditoria(\$entidad, \$accion, \$detalles = '', \$usuarioId = null) { 
        \$usuarioId = \$usuarioId ?? \$_SESSION['usuario']['id'] ?? 'system'; 
ECHO est  activado.
        \$logEntry = [ 
            'fecha' = H:i:s'), 
            'usuario_id' =
            'entidad' =
            'accion' =
            'detalles' =
            'ip' = ?? '127.0.0.1', 
            'user_agent' = ?? 'IgnumLotusIQ' 
        ]; 
ECHO est  activado.
        // Guardar en archivo de auditor¡a 
        \$auditFile = '../dxCorInv/logs/auditoria_cum_sera.log'; 
        file_put_contents(\$auditFile, json_encode(\$logEntry) . PHP_EOL, FILE_APPEND); 
ECHO est  activado.
        // Tambi‚n enviar al Ignum Maestro (iCloud) - Simulado 
        self::enviarAICloud(\$logEntry); 
    } 
ECHO est  activado.
    // Enviar logs al Ignum Maestro en iCloud (simulaci¢n) 
    private static function enviarAICloud(\$logEntry) { 
        \$icloudFile = '../logs_maestro_ignum/auditoria_' . date('Y-m-d') . '.json'; 
        if (!file_exists('../logs_maestro_ignum')) { 
            mkdir('../logs_maestro_ignum', 0777, true); 
        } 
        file_put_contents(\$icloudFile, json_encode(\$logEntry) . PHP_EOL, FILE_APPEND); 
    } 
ECHO est  activado.
    // Generar reporte de auditor¡a 
    public static function generarReporteAuditoria(\$fechaInicio, \$fechaFin) { 
        \$reporte = [ 
            'titulo' = de Auditor¡a CUM SERA', 
            'periodo' = . ' a ' . \$fechaFin, 
            'generado_el' = H:i:s'), 
            'registros' =
        ]; 
ECHO est  activado.
        // Leer logs de auditor¡a 
        \$auditFile = '../dxCorInv/logs/auditoria_cum_sera.log'; 
        if (file_exists(\$auditFile)) { 
            \$lines = file(\$auditFile, FILE_IGNORE_NEW_LINES); 
            foreach (\$lines as \$line) { 
                \$entry = json_decode(\$line, true); 
                    \$reporte['registros'][] = \$entry; 
                } 
            } 
        } 
ECHO est  activado.
        return \$reporte; 
    } 
} 
ECHO est  activado.
// Middleware para verificar permisos 
function requirePermisoCUM(\$entidad, \$accion) { 
    if (!CUMSera::verificarPermiso(\$entidad, \$accion)) { 
        http_response_code(403); 
        die('Acceso denegado. No tiene permisos para ' . \$accion . ' en ' . \$entidad); 
    } 
    // Registrar acceso 
    CUMSera::registrarAuditoria(\$entidad, \$accion, 'Acceso permitido'); 
} 
?> 
