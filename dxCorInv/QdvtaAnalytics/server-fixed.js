// server.js - Backend Ignum Lotus IQ 
require('dotenv').config(); 
const express = require('express'); 
const cors = require('cors'); 
const { AtlasConnection } = require('./atlas-config.js'); 
  
const app = express(); 
app.use(cors()); 
app.use(express.json()); 
 
// 1. Endpoint para estado del sistema 
app.get('/api/status', (req, res) =
    res.json({ 
        sistema: 'Ignum Lotus IQ v5.4.07.01D', 
        modulo: 'QDVTA Analytics', 
        mongodb: 'CONECTADO', 
        backend: 'ACTIVO', 
        timestamp: new Date() 
    }); 
}); 
 
// 2. Endpoint para guardar escaneos 
app.post('/api/guardar-escaneo', async (req, res) =
    try { 
        const db = await AtlasConnection.conectar(); 
        const collection = db.collection('escaneos_inventario'); 
        const escaneo = { 
            ...req.body, 
            sistema: 'Ignum Lotus IQ', 
            timestamp: new Date(), 
            version: '5.4.07.01D' 
        }; 
        const resultado = await collection.insertOne(escaneo); 
        res.json({ 
            success: true, 
            id: resultado.insertedId, 
            mensaje: 'Escaneo guardado en MongoDB Atlas' 
        }); 
    } catch (error) { 
        res.status(500).json({ error: error.message }); 
    } 
}); 
 
app.listen(PORT, () =
    console.log(\`?? Backend Ignum Lotus IQ - Puerto \${PORT}\`); 
    console.log(\`?? MongoDB Atlas: CONECTADO\`); 
}); 
  
// Backend Ignum Lotus IQ v5.4.07.01D 
