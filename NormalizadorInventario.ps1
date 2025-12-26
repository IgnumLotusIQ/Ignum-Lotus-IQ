# Normalizador Ignum Lotus IQ - Inventario Bodegas
function Normalizar-Inventario {
    param(
        [string]$Archivo,
        [string]$ArchivoProductos = "producto.dbf"
    )
    
    Write-Host "📦 Procesando inventario: $(Split-Path $Archivo -Leaf)" -ForegroundColor Cyan
    
    try {
        # Leer CSV de inventario
        $inventario = Import-Csv -Path $Archivo
        
        Write-Host "   ✅ Productos en inventario: $($inventario.Count)" -ForegroundColor Green
        
        # Columnas de bodegas
        $columnas = $inventario[0].PSObject.Properties.Name
        $columnasBodegas = $columnas | Where-Object { $_ -match 'BODEGA|ALMACEN|DEPOSITO' }
        
        Write-Host "   📋 Bodegas detectadas: $($columnasBodegas -join ', ')" -ForegroundColor Yellow
        
        # Verificar si existe producto.dbf
        $infoProductos = $null
        $rutaProductos = Join-Path (Split-Path $Archivo -Parent) $ArchivoProductos
        
        if (Test-Path $rutaProductos) {
            Write-Host "   🔍 Buscando producto.dbf..." -ForegroundColor Magenta
            try {
                $infoProductos = Import-Csv -Path $rutaProductos
                Write-Host "   ✅ Encontrados $($infoProductos.Count) productos en producto.dbf" -ForegroundColor Green
            } catch {
                Write-Host "   ⚠️ No se pudo leer producto.dbf" -ForegroundColor Yellow
            }
        } else {
            Write-Host "   ❌ $ArchivoProductos no encontrado" -ForegroundColor Red
        }
        
        # Procesar cada producto
        $resultados = @()
        
        foreach ($producto in $inventario) {
            # Crear objeto normalizado
            $prodNormalizado = [PSCustomObject]@{
                CODIGO = $producto.CODIGO
                DESCRIPCION = $producto.DESCRIPCION
                EXISTE_ACT_DBF = [int]$producto.EXISTE_ACT_DBF
                Procesado_En = (Get-Date -Format "yyyy-MM-dd HH:mm:ss")
            }
            
            # Agregar bodegas individuales
            foreach ($bodega in $columnasBodegas) {
                $valorBodega = $producto.$bodega
                if (-not [string]::IsNullOrWhiteSpace($valorBodega)) {
                    $prodNormalizado | Add-Member -NotePropertyName $bodega -NotePropertyValue ([int]$valorBodega)
                }
            }
            
            # Calcular total en bodegas
            $totalBodegas = 0
            foreach ($bodega in $columnasBodegas) {
                if ($prodNormalizado.PSObject.Properties[$bodega]) {
                    $totalBodegas += $prodNormalizado.$bodega
                }
            }
            
            $prodNormalizado | Add-Member -NotePropertyName "TOTAL_BODEGAS" -NotePropertyValue $totalBodegas
            
            # Verificar consistencia
            $diferencia = $prodNormalizado.EXISTE_ACT_DBF - $totalBodegas
            $prodNormalizado | Add-Member -NotePropertyName "DIFERENCIA" -NotePropertyValue $diferencia
            $prodNormalizado | Add-Member -NotePropertyName "CONSISTENTE" -NotePropertyValue ($diferencia -eq 0)
            
            $resultados += $prodNormalizado
        }
        
        # Estadísticas
        $inconsistentes = ($resultados | Where-Object { -not $_.CONSISTENTE }).Count
        Write-Host "   📊 Estadísticas:" -ForegroundColor Cyan
        Write-Host "      - Total productos: $($resultados.Count)" -ForegroundColor White
        Write-Host "      - Inconsistentes: $inconsistentes" -ForegroundColor $(if ($inconsistentes -gt 0) { "Red" } else { "Green" })
        
        return $resultados
        
    } catch {
        Write-Host "   ❌ Error: $_" -ForegroundColor Red
        return $null
    }
}

# Ejecutar prueba
Write-Host "`n🚀 Ignum Lotus IQ - Normalizador de Inventario" -ForegroundColor Green
Write-Host "===============================================`n" -ForegroundColor Gray
