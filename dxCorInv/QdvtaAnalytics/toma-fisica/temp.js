// Reemplazar funci¢n procesarCodigo con versi¢n DBF 
async function procesarCodigo() { 
    const input = document.getElementById('codigo'); 
    const codigo = input.value.trim(); 
ECHO est  activado.
    if (!codigo) { 
        alert('Ingrese un c¢digo'); 
        return; 
    } 
ECHO est  activado.
    try { 
        // Buscar en DBF (simulaci¢n) 
        const producto = await conexionDBF.buscarProducto(codigo); 
        const resultadosDiv = document.getElementById('resultados'); 
ECHO est  activado.
        if (producto) { 
            // Simular escaneo f¡sico 
            const cantidadFisica = prompt('Ingrese cantidad f¡sica escaneada para ' + producto.descripcion, producto.existencia); 
            if (cantidadFisica === null) return; 
ECHO est  activado.
            const diferencia = cantidad - producto.existencia; 
            const coincide = diferencia === 0; 
ECHO est  activado.
            // Registrar escaneo 
            const escaneo = { 
                codigo, 
                descripcion: producto.descripcion, 
                existencia: producto.existencia, 
                cantidadFisica: cantidad, 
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
            actualizarContadores(); 
            mostrarResultado(escaneo); 
            input.value = ''; 
            input.focus(); 
        } else { 
            alert('C¢digo no encontrado en inventario DBF: ' + codigo); 
        } 
    } catch (error) { 
        alert('Error al buscar producto: ' + error.message); 
    } 
} 
