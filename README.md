# ?? Ignum Lotus IQ v5.4.07.01D 
 
## ?? Sistema de gesti?n de inventario inteligente 
 
**Estado:** ?? Desarrollo activo 
**Versi?n:** v5.4.07.01D 
**Frontend:** ? Interfaz HTML/JS con Bootstrap 
**Backend:** ?? M?dulo Node.js en desarrollo 
**Base de datos:** ? MongoDB Atlas configurado 
**Sistema PHP:** ? 100% funcional (SQLite) 
 
## ??? Estructura del proyecto 
 
### ?? Carpetas principales: 
- **`07_duxFolios/`** - Interfaz web de captura (HTML/CSS/JS) 
- **`dxCorInv/QdvtaAnalytics/`** - M?dulo de analytics en Node.js 
- **`08_sistemaGeneral/`** - Sistema principal en PHP + SQLite 
- **`03_datasFons/`** - Datos y configuraci?n 
- **`05_axisCor/`** - Algoritmos y procesamiento 
 
### ?? Configuraci?n t?cnica 
- **Frontend:** HTML5, Bootstrap 5.3, JavaScript 
- **Backend:** Node.js, Express, MongoDB Atlas 
- **Sistema:** PHP 8+, SQLite 
- **Base de datos:** MongoDB Atlas (nube) + SQLite (local) 
 
## ?? Despliegue r?pido 
 
1. **Interfaz web:** Desplegar carpeta `07_duxFolios/` en Netlify/Vercel 
2. **Backend API:** Desplegar `dxCorInv/QdvtaAnalytics/` en Render/Railway 
3. **Base de datos:** MongoDB Atlas ya configurado en la nube 
4. **Sistema PHP:** Hosting tradicional con soporte PHP 
 
## ?? Instalaci?n local 
 
```bash 
# Clonar repositorio 
git clone https://github.com/usuario/ignum-lotus-iq.git 
cd ignum-lotus-iq 
 
# Configurar variables de entorno 
cp dxCorInv/QdvtaAnalytics/.env.example dxCorInv/QdvtaAnalytics/.env 
# Editar .env con tu URI de MongoDB Atlas 
 
# Instalar dependencias Node.js 
cd dxCorInv/QdvtaAnalytics 
npm install 
``` 
 
## ?? Enlaces importantes 
 
- [MongoDB Atlas](https://cloud.mongodb.com) - Base de datos en la nube 
- [Netlify](https://netlify.com) - Despliegue frontend gratis 
- [Render](https://render.com) - Despliegue backend gratis 
 
--- 
*Ignum Lotus IQ - Sistema de gesti?n de inventario inteligente* 
