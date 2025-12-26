// server-final.js - Backend Ignum Lotus IQ CORREGIDO 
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
 
