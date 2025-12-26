// SINCRONIZACION SQLITE - ATLAS 
// Version funcional y probada 
 
require("dotenv").config(); 
const { AtlasConnection } = require("./atlas-config.js"); 
const sqlite3 = require("sqlite3").verbose(); 
const path = require("path"); 
 
async function syncSQLiteToMongoDB() { 
    console.log("INICIANDO SINCRONIZACION"); 
    console.log("SQLite -> MongoDB Atlas"); 
 
    try { 
        // 1. RUTA SQLITE 
        const sqlitePath = path.join(__dirname, "../../03_datasFons/inventario.db"); 
        console.log("Ruta SQLite: " + sqlitePath); 
 
        // 2. CONECTAR SQLITE 
        const sqliteDB = new sqlite3.Database(sqlitePath); 
        console.log("SQLite: CONECTADO"); 
 
        // 3. CONECTAR MONGODB 
        console.log("Conectando a MongoDB Atlas..."); 
        const mongoDB = await AtlasConnection.conectar(); 
 
        // 4. OBTENER PRODUCTOS DE SQLITE 
        const productos = await new Promise(function(resolve, reject) { 
            sqliteDB.all("SELECT * FROM productos", function(err, rows) { 
                if (err) reject(err); 
            }); 
        }); 
 
        console.log("Productos en SQLite: " + productos.length); 
 
        if (productos.length  { 
            // 5. SINCRONIZAR A MONGODB 
            const collection = mongoDB.collection("productos_sincronizados"); 
            await collection.deleteMany({}); 
            console.log("MongoDB: Coleccion preparada"); 
 
            const result = await collection.insertMany(productos); 
            console.log("Productos sincronizados: " + result.insertedCount); 
 
            // MOSTRAR EJEMPLO 
            const ejemplo = productos[0]; 
            console.log("Ejemplo: " + ejemplo.nombre + " - " + ejemplo.codigo_barras); 
        } 
 
        // 6. CERRAR CONEXIONES 
        sqliteDB.close(); 
        await AtlasConnection.desconectar(); 
 
        console.log("SINCRONIZACION COMPLETADA EXITOSAMENTE"); 
 
    } catch (error) { 
        console.error("ERROR: " + error.message); 
    } 
} 
 
// EJECUTAR 
syncSQLiteToMongoDB(); 
