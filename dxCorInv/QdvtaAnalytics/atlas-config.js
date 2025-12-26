// atlas-config.js - Conexi¢n a MongoDB Atlas 
require('dotenv').config(); 
const { MongoClient } = require('mongodb'); 
 
const atlasConfig = { 
    uri: process.env.MONGODB_URI, 
    database: 'ignum_lotus_db', 
    colecciones: { 
        usuarios: 'usuarios', 
        logs: 'logs_sistema', 
        inventario: 'inventario_audit', 
        discrepancias: 'discrepancias_qdvta' 
    } 
}; 
 
class AtlasConnection { 
    static async conectar() { 
        try { 
            this.client = new MongoClient(atlasConfig.uri); 
            await this.client.connect(); 
            this.db = this.client.db(atlasConfig.database); 
            console.log('? Conectado a MongoDB Atlas'); 
            return this.db; 
        } catch (error) { 
            console.error('? Error conectando a Atlas:', error); 
            throw error; 
        } 
    } 
 
    static async desconectar() { 
        if (this.client) { 
            await this.client.close(); 
            console.log('?? Desconectado de Atlas'); 
        } 
    } 
} 
 
module.exports = { atlasConfig, AtlasConnection }; 
