// billing-system.js - Sistema de cobro por transacciones 
class BillingSystem { 
    static PRECIOS = { 
        ANALISIS_MACRO: 0.10,      // $0.10 por an lisis macro 
        ANALISIS_DETALLE: 0.25,    // $0.25 por an lisis detallado 
        EXPORTACION_TXT: 0.05,     // $0.05 por exportaci¢n 
        TOMA_FISICA_ESCANEO: 0.02, // $0.02 por escaneo 
        REPORTE_GENERADO: 0.15     // $0.15 por reporte 
    }; 
ECHO est  activado.
    static LIMITES_PLAN = { 
        FREE: { transacciones: 100, precio: 0 }, 
        BASIC: { transacciones: 1000, precio: 49.99 }, 
        PROFESSIONAL: { transacciones: 10000, precio: 199.99 }, 
        ENTERPRISE: { transacciones: Infinity, precio: 499.99 } 
    }; 
ECHO est  activado.
    static registrarTransaccion(tipo, usuarioId) { 
        const transaccion = { 
            id: 'tx_' + Date.now(), 
            tipo: tipo, 
            usuarioId: usuarioId, 
            fecha: new Date().toISOString(), 
            plan: this.obtenerPlanUsuario(usuarioId) 
        }; 
ECHO est  activado.
        // Guardar transacci¢n 
        this.guardarTransaccion(transaccion); 
ECHO est  activado.
        // Verificar l¡mites 
        const consumo = this.obtenerConsumoMensual(usuarioId); 
        const limite = this.LIMITES_PLAN[transaccion.plan].transacciones; 
ECHO est  activado.
            this.mostrarAlertaLimite(usuarioId, consumo, limite); 
        } 
ECHO est  activado.
        return transaccion; 
    } 
ECHO est  activado.
    static obtenerPlanUsuario(usuarioId) { 
        // Por defecto, plan FREE para demo 
    } 
ECHO est  activado.
    static guardarTransaccion(transaccion) { 
        transacciones.push(transaccion); 
        localStorage.setItem('ignum_transacciones', JSON.stringify(transacciones)); 
ECHO est  activado.
        // Enviar a servidor de facturaci¢n (simulado) 
        this.enviarAServidorFacturacion(transaccion); 
    } 
ECHO est  activado.
    static enviarAServidorFacturacion(transaccion) { 
        // Simulaci¢n de env¡o a API de facturaci¢n 
        console.log('?? Transacci¢n registrada:', transaccion); 
ECHO est  activado.
        // Aqu¡ ir¡a el fetch a la API real 
        // fetch('https://api.ignum.com/billing', { method: 'POST', body: JSON.stringify(transaccion) }) 
    } 
ECHO est  activado.
    static obtenerConsumoMensual(usuarioId) { 
        const mesActual = new Date().getMonth(); 
        const anioActual = new Date().getFullYear(); 
ECHO est  activado.
        return transacciones.filter(tx =
            const fechaTx = new Date(tx.fecha); 
                   fechaTx.getFullYear() === anioActual; 
        }).length; 
    } 
ECHO est  activado.
    static mostrarAlertaLimite(usuarioId, consumo, limite) { 
        const alerta = document.createElement('div'); 
        alerta.innerHTML = \` 
            <div style="position: fixed; top: 20px; left: 20px; right: 20px; background: #ff9800; color: white; padding: 15px; border-radius: 8px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"> 
                <a href="/planes" style="color: white; text-decoration: underline;">Actualizar plan</a> 
            </div> 
        \`; 
        document.body.appendChild(alerta); 
ECHO est  activado.
        setTimeout(() =, 10000); 
    } 
} 
ECHO est  activado.
const originalCargarNivel = window.cargarNivel; 
if (originalCargarNivel) { 
    window.cargarNivel = function(nivel) { 
        const usuarioId = 'demo_user'; // En producci¢n, obtener de sesi¢n 
        const tipo = nivel === 'MACRO' ? 'ANALISIS_MACRO' : 'ANALISIS_DETALLE'; 
        BillingSystem.registrarTransaccion(tipo, usuarioId); 
        return originalCargarNivel(nivel); 
    }; 
} 
