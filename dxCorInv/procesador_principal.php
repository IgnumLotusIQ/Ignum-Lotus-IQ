<?php 
require_once 'auth-cum-sera.php'; 
?> 
?> 
<html> 
<head> 
<title>dxCorInv - Control de Inventario</title> 
</head> 
<body> 
?> 
// dxCorInv - Control de Inventario 
$modulos = [ 
"  'QdvtaAnalytics' => ['nombre' => 'Analisis Qdvta', 'ruta' => 'QdvtaAnalytics/index.php', 'icono' => '??']," 
"  'TomaFisica' => ['nombre' => 'Toma Fisica', 'ruta' => 'QdvtaAnalytics/toma-fisica/index.php', 'icono' => '??']" 
]; 
echo "^<h1^>?? Control de Inventario^</h1^>"; 
echo "^<div style='display:flex;gap:20px;margin:20px 0;'^>"; 
foreach ($modulos as $mod) { 
"  echo \"<a href='{\$mod['ruta']}' style='padding:15px;background:#3498db;color:white;text-decoration:none;border-radius:5px;'><b>{\$mod['icono']}</b> {\$mod['nombre']}</a>\";" 
} 
echo "^</div^>"; 
?> 
</body> 
</html> 
