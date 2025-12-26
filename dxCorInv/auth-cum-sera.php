<?php 
session_start(); 
require_once '../Colibr¡/cum-sera.php'; 
ECHO est  activado.
// Verificar sesi¢n activa 
if (!isset(\$_SESSION['usuario'])) { 
    header('Location: ../Colibr¡/login.php'); 
    exit; 
} 
ECHO est  activado.
\$usuario = \$_SESSION['usuario']; 
\$rol = \$usuario['rol'] ?? 'invitado'; 
ECHO est  activado.
// Funci¢n para verificar permisos en templates 
function tienePermiso(\$entidad, \$accion) { 
    return CUMSera::verificarPermiso(\$entidad, \$accion); 
} 
?> 
