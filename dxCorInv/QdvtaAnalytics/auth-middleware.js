// auth-middleware.js - Middleware para Colibr¡ 
const jwt = require('jsonwebtoken'); 
ECHO est  activado.
class AuthMiddleware { 
    static verificarToken(req, res, next) { 
        const token = req.headers['authorization']?.split(' ')[1]; 
ECHO est  activado.
        if (!token) { 
            return res.status(401).json({ error: 'Token no proporcionado' }); 
        } 
ECHO est  activado.
        try { 
            req.usuario = decoded; 
            next(); 
        } catch (error) { 
            return res.status(401).json({ error: 'Token inv lido' }); 
        } 
    } 
ECHO est  activado.
    static verificarPermiso(modulo, accion) { 
        return (req, res, next) =
            if (!req.usuario?.permisos?.[modulo]?.[accion]) { 
                return res.status(403).json({ error: 'Permiso denegado' }); 
            } 
            next(); 
        }; 
    } 
} 
ECHO est  activado.
module.exports = AuthMiddleware; 
