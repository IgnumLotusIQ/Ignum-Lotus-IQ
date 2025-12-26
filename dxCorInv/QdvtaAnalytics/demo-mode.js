// demo-mode.js - Modo demostraci¢n para presentaciones 
class DemoMode { 
    static activar() { 
        console.log('?? Modo Demo Activado'); 
ECHO est  activado.
        // Sobrescribir funciones para mostrar datos de demostraci¢n 
        window.demoData = { 
            metricas: { 
                bodegas: 12, 
                productos: 1500, 
                discrepancias: 3 
            }, 
            discrepancias: [ 
                { codigo: 'DEMO001', descripcion: 'Producto Demo A', diferencia: -5, grave: false }, 
                { codigo: 'DEMO002', descripcion: 'Producto Demo B', diferencia: 12, grave: false }, 
                { codigo: 'DEMO003', descripcion: 'Producto Demo C', diferencia: -25, grave: true } 
            ] 
        }; 
ECHO est  activado.
        // Interceptar llamadas a funciones reales 
        const originalCargarNivel = window.cargarNivel; 
        window.cargarNivel = function(nivel) { 
            console.log('?? Demo: Mostrando nivel', nivel); 
            const resultados = document.getElementById('resultados'); 
            resultados.innerHTML = \` 
                <div class="demo-banner" style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 20px;"> 
                    <strong>?? MODO DEMO ACTIVADO</strong> - Datos de demostraci¢n 
                </div> 
                <h3>\${nivel} - Vista de demostraci¢n</h3> 
                <div class="metricas"> 
                    <div class="metrica"><span class="valor">12</span><span class="label">Bodegas demo</span></div> 
                    <div class="metrica"><span class="valor">1,500</span><span class="label">Productos</span></div> 
                    <div class="metrica"><span class="valor">3</span><span class="label">Discrepancias</span></div> 
                </div> 
            \`; 
        }; 
ECHO est  activado.
        // Mostrar notificaci¢n 
        const demoNotification = document.createElement('div'); 
        demoNotification.innerHTML = \` 
            <div style="position: fixed; top: 20px; right: 20px; background: #4CAF50; color: white; padding: 15px; border-radius: 8px; z-index: 1000; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"> 
                <small>Versi¢n para presentaciones</small> 
            </div> 
        \`; 
        document.body.appendChild(demoNotification); 
ECHO est  activado.
        // Auto-redireccionar despu‚s de 30 minutos (simulaci¢n de demo limitada) 
        setTimeout(() =
            alert('? Sesi¢n demo finalizada. Para continuar, contacte al equipo de Ignum.'); 
            window.location.href = '../Colibr¡/login.php'; 
        }, 30 * 60 * 1000); // 30 minutos 
    } 
ECHO est  activado.
    static esModoDemo() { 
               localStorage.getItem('ignum_demo_mode') === 'true'; 
    } 
} 
ECHO est  activado.
if (DemoMode.esModoDemo()) { 
    DemoMode.activar(); 
} 
