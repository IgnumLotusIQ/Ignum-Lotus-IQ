@echo off 
echo ?? Script de despliegue Ignum Lotus IQ 
echo ====================================== 
 
REM 1. Verificar PHP 
php --version 2>NUL 
if errorlevel 1 ( 
    echo ? PHP no encontrado. Instale PHP 7.4+ 
    pause 
    exit /b 1 
) 
echo ? PHP instalado 
 
REM 2. Verificar Node.js 
node --version 2>NUL 
if errorlevel 1 ( 
    echo ?? Node.js no encontrado (algoritmos no funcionar n) 
) else ( 
    echo ? Node.js instalado 
) 
 
REM 3. Crear estructura de logs 
if not exist dxCorInv\logs mkdir dxCorInv\logs 
if not exist dxCorInv\QdvtaAnalytics\logs mkdir dxCorInv\QdvtaAnalytics\logs 
echo ? Directorios de logs creados 
 
REM 4. Iniciar servidor PHP (opcional) 
echo. 
echo ?? Para iniciar servidor de desarrollo: 
echo php -S localhost:8000 -t . 
echo. 
echo ?? Acceso: http://localhost:8000/Colibr¡/login.php 
echo ?? Credenciales: admin / ignum2025 
pause 
