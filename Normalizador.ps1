# Normalizador Ignum Lotus IQ - PowerShell
function Normalizar-CSV {
    param(
        [string]$Archivo,
        [string]$TipoDatos = "financiero"
    )
    
    Write-Host "📊 Normalizando: $Archivo" -ForegroundColor Cyan
    
    try {
        # Leer CSV
        $datos = Import-Csv -Path $Archivo
        
        Write-Host "   ✅ Filas leídas: $($datos.Count)" -ForegroundColor Green
        
        # Mostrar columnas
        $columnas = $datos[0].PSObject.Properties.Name
        Write-Host "   📋 Columnas: $($columnas -join ', ')" -ForegroundColor Yellow
        
        # Normalización básica
        $datosNormalizados = @()
        
        foreach ($fila in $datos) {
            # Crear objeto normalizado
            $filaNormalizada = [PSCustomObject]@{}
            
            foreach ($col in $columnas) {
                $valor = $fila.$col
                
                # Limpiar espacios
                if ($valor -is [string]) {
                    $valor = $valor.Trim()
                }
                
                $filaNormalizada | Add-Member -NotePropertyName $col -NotePropertyValue $valor
            }
            
            # Agregar fecha de procesamiento
            $filaNormalizada | Add-Member -NotePropertyName "Procesado_En" -NotePropertyValue (Get-Date -Format "yyyy-MM-dd HH:mm:ss")
            
            $datosNormalizados += $filaNormalizada
        }
        
        # Devolver datos normalizados
        return $datosNormalizados
        
    } catch {
        Write-Host "   ❌ Error: $_" -ForegroundColor Red
        return $null
    }
}

# Función para procesar múltiples archivos
function Procesar-LoteCSV {
    param(
        [string]$Patron = "*.csv",
        [string]$Carpeta = "Q_dvta\Data\Data Fons\dbf"
    )
    
    $resultados = @{}
    
    # Buscar archivos
    $archivos = Get-ChildItem -Path $Carpeta -Filter $Patron
    
    Write-Host "🔍 Encontrados $($archivos.Count) archivos" -ForegroundColor Magenta
    
    foreach ($archivo in $archivos) {
        $datos = Normalizar-CSV -Archivo $archivo.FullName
        
        $resultados[$archivo.Name] = @{
            Estado = if ($datos) { "Exito" } else { "Error" }
            Filas = if ($datos) { $datos.Count } else { 0 }
            Columnas = if ($datos) { ($datos[0].PSObject.Properties.Name -join ', ') } else { "" }
        }
    }
    
    return $resultados
}

# Ejecutar ejemplo
Write-Host "`n🚀 Ignum Lotus IQ - Normalizador" -ForegroundColor Green
Write-Host "=================================`n" -ForegroundColor Gray
