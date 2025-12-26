<?php 
session_start(); 
ECHO est  activado.
// Verificar sesi¢n activa 
if (!isset(\$_SESSION['usuario'])) { 
    header('Location: ../../Colibr¡/login.php'); 
    exit; 
} 
ECHO est  activado.
\$usuario = \$_SESSION['usuario']; 
\$rol = \$usuario['rol'] ?? 'invitado'; 
ECHO est  activado.
// Permisos por rol 
\$permisos = [ 
    'admin' =, 'editar' =, 'exportar' =, 'toma_fisica' =
    'inventario' =, 'editar' =, 'exportar' =, 'toma_fisica' =
    'auditor' =, 'editar' =, 'exportar' =, 'toma_fisica' =
    'invitado' =, 'editar' =, 'exportar' =, 'toma_fisica' =
]; 
?> 
