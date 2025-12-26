<?php 
session_start(); 
require_once 'cum-sera.php'; 
ECHO est  activado.
// Base de datos de usuarios con CUM SERA 
\$usuarios = [ 
    'superadmin' =, 'nombre' = Administrador', 'rol' =, 'email' =
    'admin' =, 'nombre' =, 'rol' =, 'email' =
    'inventario' =, 'nombre' = de Inventario', 'rol' =, 'email' =
    'auditor' =, 'nombre' = Interno', 'rol' =, 'email' =
    'demo' =, 'nombre' = Demo', 'rol' =, 'email' =
]; 
ECHO est  activado.
if (\$_SERVER['REQUEST_METHOD'] === 'POST') { 
    \$usuario = \$_POST['usuario'] ?? ''; 
    \$password = \$_POST['password'] ?? ''; 
ECHO est  activado.
        \$_SESSION['usuario'] = [ 
            'id' =
            'nombre' =
            'rol' =
            'email' =
            'login_time' =
            'session_id' =
        ]; 
ECHO est  activado.
        // Registrar auditor¡a de login 
        CUMSera::registrarAuditoria('autenticacion', 'login', 'Login exitoso: ' . \$usuario); 
ECHO est  activado.
        // Redirigir seg£n rol 
        header('Location: ../dxCorInv/procesador_principal.php'); 
        exit; 
    } else { 
        // Registrar intento fallido 
        CUMSera::registrarAuditoria('autenticacion', 'login_fallido', 'Intento fallido: ' . \$usuario, 'system'); 
ECHO est  activado.
        header('Location: login.php?error=1'); 
        exit; 
    } 
} 
?> 
