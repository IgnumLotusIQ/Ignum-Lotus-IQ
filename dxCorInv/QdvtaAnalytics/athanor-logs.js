// athanor-logs.js - Integraci¢n con Athanor Ignis logs 
const { AtlasConnection } = require('./atlas-config.js'); 
ECHO est  activado.
class AthanorLogger { 
    static async logAccion(usuarioId, modulo, accion, detalles) { 
        try { 
            const db = await AtlasConnection.conectar(); 
            const logEntry = { 
                usuarioId, 
                modulo, 
                accion, 
                detalles, 
                fecha: new Date(), 
                ip: '127.0.0.1', // Obtener de request 
                userAgent: 'IgnumLotusIQ/5.4.07' 
            }; 
ECHO est  activado.
            await db.collection('logs_sistema').insertOne(logEntry); 
            console.log('?? Log registrado en Athanor Ignis:', { modulo, accion }); 
ECHO est  activado.
        } catch (error) { 
            console.error('? Error registrando log:', error); 
            // Fallback a archivo local 
            this.logLocal(logEntry); 
        } 
    } 
ECHO est  activado.
    static logLocal(entry) { 
        const fs = require('fs'); 
        const path = require('path'); 
        const logFile = path.join(__dirname, 'logs', 'athanor_fallback.log'); 
        fs.appendFileSync(logFile, JSON.stringify(entry) + '\n'); 
    } 
} 
ECHO est  activado.
module.exports = AthanorLogger; 
