<?php 
session_start(); 
ECHO est  activado.
// Base de datos de usuarios (temporal - luego Atlas) 
\$usuarios = [ 
    'admin' =, 'nombre' =, 'rol' =
    'inventario' =, 'nombre' = Inventario', 'rol' =
    'auditor' =, 'nombre' =, 'rol' =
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
            'login_time' =
        ]; 
ECHO est  activado.
        // Redirigir al m¢dulo principal 
        header('Location: ../dxCorInv/procesador_principal.php'); 
        exit; 
    } else { 
        header('Location: login.php?error=1'); 
        exit; 
    } 
} 
?> 
