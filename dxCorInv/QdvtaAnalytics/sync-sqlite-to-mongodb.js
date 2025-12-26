// sync-sqlite-to-mongodb.js 
require('dotenv').config(); 
const { AtlasConnection } = require('./atlas-config.js'); 
const sqlite3 = require('sqlite3').verbose(); 
const path = require('path'); 
 
async function syncSQLiteToMongoDB() { 
    console.log('?? Sincronizando SQLite  MongoDB Atlas'); 
 
    try { 
        // 1. Ruta a SQLite 
        const sqlitePath = path.join(__dirname, '../../03_datasFons/inventario.db'); 
        console.log(\`?? SQLite: \${sqlitePath}\`); 
