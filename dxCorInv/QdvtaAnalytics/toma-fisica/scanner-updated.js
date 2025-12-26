// Actualizar scanner.js con conexi¢n DBF 
const ConexionDBF = require('./conexion-dbf.js'); 
const conexionDBF = new ConexionDBF(); 
ECHO est  activado.
// scanner.js - M¢dulo de toma f¡sica 
let escaneos = []; 
let contadores = { total: 0, coincide: 0, discrepa: 0 }; 
ECHO est  activado.
// Base de datos simulada (despu‚s se conectar  con DBF real) 
    { codigo: '1225056', descripcion: 'Producto A', existencia: 11, ubicacion: 'B01' }, 
    { codigo: '7020021100', descripcion: 'Producto B', existencia: 98, ubicacion: 'B02' }, 
    { codigo: '801234567', descripcion: 'Producto C', existencia: 25, ubicacion: 'B03' } 
]; 
ECHO est  activado.
function procesarCodigo() { 
ECHO est  activado.
    if (!codigo) { 
        alert('Ingrese un c¢digo'); 
        return; 
    } 
ECHO est  activado.
    // Buscar en inventario 
ECHO est  activado.
    if (producto) { 
        // Simular cantidad f¡sica escaneada (aleatoria para demo) 
ECHO est  activado.
        // Registrar escaneo 
            codigo, 
            descripcion: producto.descripcion, 
            existencia: producto.existencia, 
            cantidadFisica, 
            diferencia, 
            coincide, 
            fecha: new Date().toLocaleString(), 
            ubicacion: producto.ubicacion 
        }; 
ECHO est  activado.
        escaneos.push(escaneo); 
        contadores.total++; 
        if (coincide) contadores.coincide++; 
        else contadores.discrepa++; 
ECHO est  activado.
        // Actualizar contadores 
        actualizarContadores(); 
ECHO est  activado.
        // Mostrar resultado 
        mostrarResultado(escaneo); 
ECHO est  activado.
        // Limpiar input y enfocar para pr¢ximo escaneo 
        input.value = ''; 
        input.focus(); 
    } else { 
        alert('C¢digo no encontrado en inventario: ' + codigo); 
    } 
} 
ECHO est  activado.
function mostrarResultado(escaneo) { 
ECHO est  activado.
    </div>; 
ECHO est  activado.
    // Agregar al principio 
    resultadosDiv.innerHTML = html + resultadosDiv.innerHTML; 
} 
ECHO est  activado.
function actualizarContadores() { 
    document.getElementById('totalEscaneados').textContent = contadores.total; 
    document.getElementById('totalCoinciden').textContent = contadores.coincide; 
    document.getElementById('totalDiscrepan').textContent = contadores.discrepa; 
} 
ECHO est  activado.
function iniciarEscaneo() { 
    alert('Funci¢n de c mara activada (simulaci¢n). Apunte la c mara al c¢digo.'); 
    // En producci¢n, aqu¡ ir¡a la integraci¢n con API de c mara/QR 
} 
ECHO est  activado.
function generarReporte() { 
    if (escaneos.length === 0) { 
        alert('No hay datos escaneados'); 
        return; 
    } 
ECHO est  activado.
    let reporte = 'REPORTE DE TOMA FÖSICA\n'; 
    reporte += '=======================\n\n'; 
    reporte += 'Fecha: ' + new Date().toLocaleString() + '\n'; 
    reporte += 'Total escaneados: ' + contadores.total + '\n'; 
    reporte += 'Coincidencias: ' + contadores.coincide + '\n'; 
    reporte += 'Discrepancias: ' + contadores.discrepa + '\n\n'; 
    reporte += 'DETALLE:\n'; 
    reporte += '--------\n'; 
ECHO est  activado.
    escaneos.forEach((e, i) =
        reporte += `${i+1}. ${e.codigo} - ${e.descripcion}\n`; 
