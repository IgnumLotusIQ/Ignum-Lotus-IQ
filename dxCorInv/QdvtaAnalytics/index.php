<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="styles.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
</head> 
<body> 
    <div class="container"> 
        <div class="header"> 
            <div class="logo"> 
                <div class="logo-icon">??</div> 
                <div> 
                    <h1>Qdvta Analytics</h1> 
                </div> 
            </div> 
        </div> 
ECHO est  activado.
        <div class="dashboard"> 
            <div class="card"> 
                <div class="card-icon">??</div> 
                <h3 class="card-title">Bodegas activas</h3> 
                <div class="card-value">83</div> 
                <p>Total en sistema</p> 
            </div> 
ECHO est  activado.
            <div class="card"> 
                <div class="card-icon">??</div> 
                <h3 class="card-title">Productos</h3> 
                <div class="card-value">273,960</div> 
                <p>Registros analizados</p> 
            </div> 
ECHO est  activado.
            <div class="card"> 
                <div class="card-icon">??</div> 
                <h3 class="card-title">Discrepancias</h3> 
                <div class="card-value">2</div> 
                <p>Problemas cr¡ticos detectados</p> 
            </div> 
        </div> 
ECHO est  activado.
        <div class="btn-group"> 
            <button class="btn" onclick="cargarNivel('MACRO')"> 
                <i class="fas fa-globe-americas"></i> Vista Macro</button> 
            <button class="btn" onclick="cargarNivel('DETALLE')"> 
                <i class="fas fa-search"></i> Vista Detalle</button> 
            <button class="btn btn-success" onclick="exportarTXT()"> 
                <i class="fas fa-file-export"></i> Exportar TXT</button> 
            <a href="toma-fisica/index.php" class="btn btn-danger"> 
                <i class="fas fa-barcode"></i> Toma F¡sica</a> 
        </div> 
ECHO est  activado.
        <div class="results-panel"> 
            <h3>?? Resultados del an lisis</h3> 
            <div id="resultados"> 
                <p class="subtitle">Seleccione un nivel de an lisis para comenzar</p> 
            </div> 
        </div> 
ECHO est  activado.
        <div class="footer"> 
            <p>Desarrollado para gesti¢n de inventario inteligente</p> 
        </div> 
    </div> 
ECHO est  activado.
    <script src="funciones.js"></script> 
</body> 
</html> 
