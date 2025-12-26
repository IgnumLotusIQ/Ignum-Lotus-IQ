// test-conexion.js 
const ConexionQdvta = require('./conexion.js'); 
const q = new ConexionQdvta(); 
q.ejecutarAnalisis('MACRO').then(function(r) { 
    console.log('Test exitoso:', r); 
}).catch(function(e) { console.error('Error:', e); }); 
