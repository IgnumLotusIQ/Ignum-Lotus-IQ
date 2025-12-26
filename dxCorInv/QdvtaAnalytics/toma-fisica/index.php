<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="../styles.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <style> 
        .toma-container { 
            background: white; 
            border-radius: 10px; 
            padding: 30px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
            margin-top: 20px; 
        } 
        .scanner-area { 
            border: 3px dashed #3498db; 
            padding: 40px; 
            text-align: center; 
            border-radius: 10px; 
            margin: 20px 0; 
            background: #f8f9fa; 
        } 
        .codigo-input { 
            width: 100%; 
            padding: 15px; 
            font-size: 18px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            text-align: center; 
            margin: 15px 0; 
        } 
        .resultado-item { 
            background: #f8f9fa; 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 8px; 
            border-left: 4px solid #3498db; 
        } 
        .resultado-item.coincide { 
            border-left-color: #2ecc71; 
        } 
        .resultado-item.discrepancia { 
            border-left-color: #e74c3c; 
        } 
    </style> 
</head> 
<body> 
    <div class="container"> 
        <div class="header"> 
            <p class="subtitle">Escaneo y comparaci¢n de inventario f¡sico</p> 
        </div> 
ECHO est  activado.
        <div class="toma-container"> 
            <div class="scanner-area"> 
                <p>Use el lector de c¢digos de barras o ingrese manualmente</p> 
                <input type="text" id="codigo" class="codigo-input" placeholder="C¢digo de barras o QR" autofocus> 
                <button class="btn" onclick="procesarCodigo()"> 
                    <i class="fas fa-search"></i> Comparar con inventario</button> 
                <button class="btn btn-success" onclick="iniciarEscaneo()"> 
                    <i class="fas fa-camera"></i> Usar c mara</button> 
            </div> 
ECHO est  activado.
            <div class="metricas"> 
                <div class="metrica"> 
                    <span class="valor" id="totalEscaneados">0</span> 
                    <span class="label">Escaneados</span> 
                </div> 
                <div class="metrica"> 
                    <span class="valor" id="totalCoinciden">0</span> 
                    <span class="label">Coinciden</span> 
                </div> 
                <div class="metrica"> 
                    <span class="valor" id="totalDiscrepan">0</span> 
                    <span class="label">Discrepancias</span> 
                </div> 
            </div> 
ECHO est  activado.
            <div id="resultados"> 
                <p class="subtitle">Escane‚ el primer c¢digo para comenzar</p> 
            </div> 
ECHO est  activado.
            <div class="btn-group"> 
                <button class="btn" onclick="generarReporte()"> 
                    <i class="fas fa-file-export"></i> Generar reporte</button> 
                <button class="btn btn-success" onclick="imprimirEtiquetas()"> 
                    <i class="fas fa-print"></i> Imprimir etiquetas</button> 
                <a href="../index.php" class="btn"> 
                    <i class="fas fa-arrow-left"></i> Volver al an lisis</a> 
            </div> 
        </div> 
    </div> 
ECHO est  activado.
    <script src="scanner.js"></script> 
</body> 
</html> 
