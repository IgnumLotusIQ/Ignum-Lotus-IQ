// MÓDULO PRINCIPAL: ignum-analytics.js
const dbf = require('node-dbf');
const fs = require('fs');
const path = require('path');

class IgnumAnalytics {
    constructor(config = {}) {
        this.config = {
            // Parámetros de análisis
            nivel: config.nivel || 'PRODUCTO', // PRODUCTO, BODEGA, NACIONAL, MES
            agruparPor: config.agruparPor || 'CODIGO', // CODIGO, BODEGA, FECHA, MES
            incluirHijos: config.incluirHijos || false,
            fechaDesde: config.fechaDesde || null,
            fechaHasta: config.fechaHasta || null,
            
            // Rutas
            rutaCSV: config.rutaCSV || 'Qdvta_Saldo Inicial 2024.csv',
            rutaProducto: config.rutaProducto || 'PRODUCTO.DBF',
            
            // Logging
            verbose: config.verbose || false
        };
        
        this.cache = {};
        this.log(`📊 Ignum Analytics inicializado - Nivel: ${this.config.nivel}`);
    }
    
    log(mensaje) {
        if (this.config.verbose) {
            console.log(`[Ignum] ${mensaje}`);
        }
    }
    
    // ==================== MÉTODOS PRINCIPALES ====================
    
    async analizar(parametros = {}) {
        const configAnalisis = { ...this.config, ...parametros };
        this.log(`🔍 Iniciando análisis con parámetros: ${JSON.stringify(configAnalisis)}`);
        
        switch(configAnalisis.nivel.toUpperCase()) {
            case 'PRODUCTO':
                return await this.analizarPorProducto(configAnalisis);
                
            case 'BODEGA':
                return await this.analizarPorBodega(configAnalisis);
                
            case 'NACIONAL':
                return await this.analizarNacional(configAnalisis);
                
            case 'MES':
                return await this.analizarPorMes(configAnalisis);
                
            default:
                throw new Error(`Nivel no soportado: ${configAnalisis.nivel}`);
        }
    }
    
    async analizarPorProducto(config) {
        const { codigo, incluirHijos } = config;
        
        if (!codigo) {
            throw new Error('Se requiere código para análisis por producto');
        }
        
        this.log(`📦 Analizando producto: ${codigo} ${incluirHijos ? '(con hijos)' : ''}`);
        
        // Obtener variantes del código
        const variantes = incluirHijos ? 
            await this.obtenerVariantesCodigo(codigo) : 
            [codigo];
        
        const resultados = [];
        
        for (const variante of variantes) {
            const resultado = {
                codigo: variante,
                datos: {
                    saldoInicial: await this.obtenerSaldoInicialCSV(variante),
                    existenciaActual: await this.obtenerExistenciaActual(variante),
                    movimientos: await this.obtenerMovimientosProducto(variante)
                }
            };
            
            // Calcular
            resultado.calculos = this.calcularProducto(resultado.datos);
            
            resultados.push(resultado);
        }
        
        // Si hay múltiples variantes, agregar total
        if (variantes.length > 1) {
            const total = this.calcularTotalVariantes(resultados);
            resultados.push(total);
        }
        
        return {
            tipo: 'PRODUCTO',
            parametros: config,
            resultados: resultados,
            timestamp: new Date().toISOString()
        };
    }
    
    async analizarPorBodega(config) {
        const { bodega, fechaDesde, fechaHasta } = config;
        
        if (!bodega) {
            throw new Error('Se requiere bodega para análisis por bodega');
        }
        
        this.log(`🏭 Analizando bodega: ${bodega}`);
        
        // Obtener todos los productos con saldo en esta bodega
        const productosBodega = await this.obtenerProductosPorBodega(bodega);
        
        const resultados = [];
        let totalValor = 0;
        
        for (const producto of productosBodega.slice(0, 50)) { // Limitar a 50 para prueba
            const movimientos = await this.obtenerMovimientosProducto(producto.codigo, bodega, fechaDesde, fechaHasta);
            
            const resultado = {
                codigo: producto.codigo,
                descripcion: producto.descripcion,
                saldoInicial: producto.saldoInicial,
                existenciaActual: producto.existenciaActual || 0,
                movimientos: movimientos,
                valor: (producto.existenciaActual || 0) * (producto.costo || 0)
            };
            
            resultados.push(resultado);
            totalValor += resultado.valor;
        }
        
        return {
            tipo: 'BODEGA',
            bodega: bodega,
            totalProductos: productosBodega.length,
            totalValor: totalValor,
            resultados: resultados,
            timestamp: new Date().toISOString()
        };
    }
    
    async analizarNacional(config) {
        this.log('🇪🇨 Analizando nivel nacional');
        
        // Obtener todas las bodegas del CSV
        const bodegas = await this.obtenerBodegasCSV();
        
        const resultadosBodegas = [];
        let totalNacional = 0;
        
        for (const bodega of bodegas.slice(0, 10)) { // Limitar para prueba
            const resBodega = await this.analizarPorBodega({ bodega, ...config });
            resultadosBodegas.push(resBodega);
            totalNacional += resBodega.totalValor || 0;
        }
        
        return {
            tipo: 'NACIONAL',
            totalBodegas: bodegas.length,
            totalValorNacional: totalNacional,
            bodegasAnalizadas: resultadosBodegas,
            timestamp: new Date().toISOString()
        };
    }
    
    async analizarPorMes(config) {
        const { mes, año } = config;
        
        if (!mes || !año) {
            throw new Error('Se requiere mes y año para análisis mensual');
        }
        
        this.log(`📅 Analizando mes: ${mes}/${año}`);
        
        // Obtener movimientos del mes
        const movimientosMes = await this.obtenerMovimientosPorMes(mes, año);
        
        // Agrupar por producto
        const agrupados = this.agruparMovimientosPorProducto(movimientosMes);
        
        return {
            tipo: 'MES',
            mes: mes,
            año: año,
            totalMovimientos: movimientosMes.length,
            productos: agrupados,
            timestamp: new Date().toISOString()
        };
    }
    
    // ==================== MÉTODOS DE DATOS ====================
    
    async obtenerSaldoInicialCSV(codigo) {
        const cacheKey = `saldo_csv_${codigo}`;
        if (this.cache[cacheKey]) return this.cache[cacheKey];
        
        let total = 0;
        
        try {
            const contenido = fs.readFileSync(this.config.rutaCSV, 'utf8');
            const lineas = contenido.split('\n').filter(l => l.trim() !== '');
            
            for (let i = 1; i < lineas.length; i++) {
                const partes = lineas[i].split(';').map(p => p.trim());
                if (partes.length >= 6) {
                    const codigoCSV = partes[0];
                    if (codigoCSV === codigo || 
                        (this.config.incluirHijos && codigoCSV.startsWith(codigo))) {
                        total += parseFloat(partes[2].replace(',', '.')) || 0;
                    }
                }
            }
        } catch (e) {
            this.log(`⚠️ Error leyendo CSV: ${e.message}`);
        }
        
        this.cache[cacheKey] = total;
        return total;
    }
    
    async obtenerExistenciaActual(codigo) {
        const cacheKey = `existencia_${codigo}`;
        if (this.cache[cacheKey]) return this.cache[cacheKey];
        
        return new Promise((resolve) => {
            if (!fs.existsSync(this.config.rutaProducto)) {
                resolve(0);
                return;
            }
            
            const parser = new dbf.default(this.config.rutaProducto);
            
            parser.on('record', (record) => {
                const codart = record.CODART ? record.CODART.toString().trim() : '';
                if (codart === codigo) {
                    const existencia = parseInt(record.EXISTE_ACT || 0);
                    this.cache[cacheKey] = existencia;
                    resolve(existencia);
                }
            });
            
            parser.on('end', () => {
                this.cache[cacheKey] = 0;
                resolve(0);
            });
            
            parser.on('error', () => {
                this.cache[cacheKey] = 0;
                resolve(0);
            });
            
            parser.parse();
        });
    }
    
    async obtenerVariantesCodigo(codigoPadre) {
        const variantes = [codigoPadre];
        
        // Buscar en PRODUCTO.DBF variantes que empiecen con el código padre
        return new Promise((resolve) => {
            if (!fs.existsSync(this.config.rutaProducto)) {
                resolve(variantes);
                return;
            }
            
            const parser = new dbf.default(this.config.rutaProducto);
            
            parser.on('record', (record) => {
                const codart = record.CODART ? record.CODART.toString().trim() : '';
                if (codart.startsWith(codigoPadre) && codart !== codigoPadre) {
                    variantes.push(codart);
                }
            });
            
            parser.on('end', () => resolve([...new Set(variantes)]));
            parser.on('error', () => resolve(variantes));
            
            parser.parse();
        });
    }
    
    async obtenerMovimientosProducto(codigo, bodegaFiltro = null, fechaDesde = null, fechaHasta = null) {
        const movimientos = {
            entradas: [],
            salidas: [],
            otros: []
        };
        
        // Archivos a analizar
        const archivos = [
            { nombre: 'RENPRO.DBF', tipo: 'PRODUCCION', campoCodigo: 'CODART' },
            { nombre: 'RENTRANS.DBF', tipo: 'TRANSFERENCIA', campoCodigo: 'CODMOVART' },
            { nombre: 'RENFACT.DBF', tipo: 'FACTURACION', campoCodigo: 'ITEM' }
        ];
        
        for (const archivo of archivos) {
            if (!fs.existsSync(archivo.nombre)) continue;
            
            const registros = await this.leerMovimientosArchivo(
                archivo.nombre, 
                codigo, 
                archivo.campoCodigo,
                bodegaFiltro,
                fechaDesde,
                fechaHasta
            );
            
            // Clasificar movimientos
            registros.forEach(reg => {
                const clasificacion = this.clasificarMovimiento(archivo.nombre, reg);
                
                if (clasificacion === 'ENTRADA') {
                    movimientos.entradas.push({ ...reg, fuente: archivo.nombre });
                } else if (clasificacion === 'SALIDA') {
                    movimientos.salidas.push({ ...reg, fuente: archivo.nombre });
                } else {
                    movimientos.otros.push({ ...reg, fuente: archivo.nombre });
                }
            });
        }
        
        return movimientos;
    }
    
    async leerMovimientosArchivo(archivo, codigo, campoCodigo, bodegaFiltro, fechaDesde, fechaHasta) {
        return new Promise((resolve) => {
            const registros = [];
            
            try {
                const parser = new dbf.default(archivo);
                
                parser.on('record', (record) => {
                    const codigoReg = record[campoCodigo] ? record[campoCodigo].toString().trim() : '';
                    
                    if (codigoReg === codigo) {
                        // Aplicar filtros
                        const bodega = record.ALMACEN ? record.ALMACEN.toString().trim() : '00';
                        
                        if (bodegaFiltro && bodega !== bodegaFiltro) {
                            return;
                        }
                        
                        // Filtrar por fecha si se especifica
                        const fecha = record.FECHA || '';
                        if (fechaDesde && fecha < fechaDesde) return;
                        if (fechaHasta && fecha > fechaHasta) return;
                        
                        const registro = {
                            cantidad: Math.abs(parseFloat(record.CANTIDAD || 0)),
                            bodega: bodega,
                            documento: record.NUMFAC || record.NUMORD || '',
                            tipo: record.TIPO || '',
                            fecha: fecha
                        };
                        
                        registros.push(registro);
                    }
                });
                
                parser.on('end', () => resolve(registros));
                parser.on('error', () => resolve([]));
                
                parser.parse();
            } catch (error) {
                this.log(`Error leyendo ${archivo}: ${error.message}`);
                resolve([]);
            }
        });
    }
    
    clasificarMovimiento(archivo, registro) {
        const nombreArchivo = archivo.toUpperCase();
        
        if (nombreArchivo.includes('PRO')) return 'ENTRADA';
        
        if (nombreArchivo.includes('FACT')) {
            return registro.documento.includes('NC') ? 'ENTRADA' : 'SALIDA';
        }
        
        if (nombreArchivo.includes('TRANS')) {
            const tipo = registro.tipo.toUpperCase();
            if (tipo.includes('E')) return 'ENTRADA';
            if (tipo.includes('S')) return 'SALIDA';
        }
        
        return 'DESCONOCIDO';
    }
    
    // ==================== MÉTODOS DE CÁLCULO ====================
    
    calcularProducto(datos) {
        const saldoInicial = datos.saldoInicial;
        const existenciaActual = datos.existenciaActual;
        
        const totalEntradas = datos.movimientos.entradas.reduce((s, e) => s + e.cantidad, 0);
        const totalSalidas = datos.movimientos.salidas.reduce((s, sld) => s + sld.cantidad, 0);
        
        const calculado = saldoInicial + totalEntradas - totalSalidas;
        const diferencia = calculado - existenciaActual;
        const porcentaje = existenciaActual > 0 ? (Math.abs(diferencia) / existenciaActual * 100).toFixed(2) : '0.00';
        
        return {
            saldoInicial,
            existenciaActual,
            totalEntradas,
            totalSalidas,
            calculado,
            diferencia,
            porcentaje,
            estado: diferencia === 0 ? 'CUADRADO' : diferencia > 0 ? 'SOBRANTE' : 'FALTANTE'
        };
    }
    
    calcularTotalVariantes(resultados) {
        const total = {
            codigo: 'TOTAL_VARIANTES',
            datos: {
                saldoInicial: 0,
                existenciaActual: 0,
                movimientos: { entradas: [], salidas: [], otros: [] }
            }
        };
        
        resultados.forEach(r => {
            total.datos.saldoInicial += r.datos.saldoInicial || 0;
            total.datos.existenciaActual += r.datos.existenciaActual || 0;
            total.datos.movimientos.entradas.push(...r.datos.movimientos.entradas);
            total.datos.movimientos.salidas.push(...r.datos.movimientos.salidas);
        });
        
        total.calculos = this.calcularProducto(total.datos);
        total.calculos.esTotal = true;
        
        return total;
    }
    
    // ==================== MÉTODOS AUXILIARES ====================
    
    async obtenerProductosPorBodega(bodega) {
        const productos = [];
        
        try {
            const contenido = fs.readFileSync(this.config.rutaCSV, 'utf8');
            const lineas = contenido.split('\n').filter(l => l.trim() !== '');
            
            for (let i = 1; i < lineas.length; i++) {
                const partes = lineas[i].split(';').map(p => p.trim());
                if (partes.length >= 6) {
                    const bodegaCSV = partes[5] || '00';
                    if (bodegaCSV === bodega) {
                        const codigo = partes[0];
                        productos.push({
                            codigo: codigo,
                            descripcion: partes[1] || '',
                            saldoInicial: parseFloat(partes[2].replace(',', '.')) || 0
                        });
                    }
                }
            }
        } catch (e) {
            this.log(`Error obteniendo productos por bodega: ${e.message}`);
        }
        
        return productos;
    }
    
    async obtenerBodegasCSV() {
        const bodegas = new Set(['00']);
        
        try {
            const contenido = fs.readFileSync(this.config.rutaCSV, 'utf8');
            const lineas = contenido.split('\n').filter(l => l.trim() !== '');
            
            for (let i = 1; i < lineas.length; i++) {
                const partes = lineas[i].split(';');
                if (partes.length >= 6) {
                    const bodega = partes[5]?.trim();
                    if (bodega) bodegas.add(bodega);
                }
            }
        } catch (e) {
            this.log(`Error obteniendo bodegas: ${e.message}`);
        }
        
        return Array.from(bodegas);
    }
    
    // ==================== EXPORTACIÓN ====================
    
    async exportarJSON(resultado, nombreArchivo = null) {
        const archivo = nombreArchivo || `ignum_analytics_${Date.now()}.json`;
        fs.writeFileSync(archivo, JSON.stringify(resultado, null, 2));
        this.log(`💾 JSON exportado: ${archivo}`);
        return archivo;
    }
    
    async exportarCSV(resultado, nombreArchivo = null) {
        const archivo = nombreArchivo || `ignum_analytics_${Date.now()}.csv`;
        
        let csv = '';
        
        switch(resultado.tipo) {
            case 'PRODUCTO':
                csv = this.generarCSVProductos(resultado);
                break;
            case 'BODEGA':
                csv = this.generarCSVBodegas(resultado);
                break;
            default:
                csv = 'Tipo no soportado para CSV';
        }
        
        fs.writeFileSync(archivo, csv);
        this.log(`📊 CSV exportado: ${archivo}`);
        return archivo;
    }
    
    generarCSVProductos(resultado) {
        let csv = 'CODIGO;DESCRIPCION;SALDO_INICIAL;EXISTENCIA_ACTUAL;ENTRADAS;SALIDAS;CALCULADO;DIFERENCIA;PORCENTAJE;ESTADO\n';
        
        resultado.resultados.forEach(r => {
            if (r.calculos) {
                csv += `${r.codigo};"${r.datos.descripcion || ''}";${r.calculos.saldoInicial};${r.calculos.existenciaActual};${r.calculos.totalEntradas};${r.calculos.totalSalidas};${r.calculos.calculado};${r.calculos.diferencia};${r.calculos.porcentaje}%;${r.calculos.estado}\n`;
            }
        });
        
        return csv;
    }
    
    generarCSVBodegas(resultado) {
        let csv = 'BODEGA;TOTAL_PRODUCTOS;TOTAL_VALOR\n';
        csv += `${resultado.bodega};${resultado.totalProductos};${resultado.totalValor}\n`;
        return csv;
    }
}

// Exportar para uso en Node.js
module.exports = IgnumAnalytics;

// Si se ejecuta directamente, mostrar ayuda
if (require.main === module) {
    console.log(`
🎯 IGNUM ANALYTICS - MÓDULO DE ANÁLISIS
    
Uso:
    const IgnumAnalytics = require('./ignum-analytics');
    const analizador = new IgnumAnalytics({ verbose: true });
    
    // Análisis por producto
    const resultado = await analizador.analizar({
        nivel: 'PRODUCTO',
        codigo: '1225056',
        incluirHijos: false
    });
    
    // Exportar resultados
    await analizador.exportarJSON(resultado);
    await analizador.exportarCSV(resultado);
    
Niveles disponibles:
    - PRODUCTO: Análisis por código específico
    - BODEGA: Análisis por bodega
    - NACIONAL: Análisis a nivel nacional
    - MES: Análisis por mes
    
Configuración:
    const config = {
        nivel: 'PRODUCTO',    // Nivel de análisis
        agruparPor: 'CODIGO', // Agrupar por código, bodega, fecha
        incluirHijos: false,  // Incluir variantes del código
        fechaDesde: '2024-01-01',
        fechaHasta: '2024-12-31',
        rutaCSV: 'ruta/al/archivo.csv',
        rutaProducto: 'ruta/al/PRODUCTO.DBF',
        verbose: true         // Mostrar logs
    };
    `);
}
 
// ==================== EXPORTACI�N ==================== 
module.exports = IgnumAnalytics; 
// Tambi�n exportar como propiedad named 
module.exports.IgnumAnalytics = IgnumAnalytics; 
