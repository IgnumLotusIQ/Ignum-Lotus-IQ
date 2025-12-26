<?php 
session_start(); 
?> 
<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Ignum Lotus IQ - Colibr¡</title> 
    <style> 
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Segoe UI', sans-serif; 
        } 
        .login-container { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            width: 350px; 
            text-align: center; 
        } 
        .logo { 
            font-size: 48px; 
            color: #2c3e50; 
            margin-bottom: 20px; 
        } 
        h2 { 
            color: #2c3e50; 
            margin-bottom: 30px; 
        } 
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px; 
        } 
        button { 
            background: #3498db; 
            color: white; 
            border: none; 
            padding: 12px 30px; 
            border-radius: 8px; 
            font-size: 16px; 
            cursor: pointer; 
            width: 100%; 
            margin-top: 10px; 
        } 
        button:hover { 
            background: #2980b9; 
        } 
    </style> 
</head> 
<body> 
    <div class="login-container"> 
        <div class="logo">??</div> 
        <h2>Colibr¡ - Ignum Lotus IQ</h2> 
        <form method="POST" action="auth.php"> 
            <input type="text" name="usuario" placeholder="Usuario" required autofocus> 
            <input type="password" name="password" placeholder="Contrase¤a" required> 
            <button type="submit">Ingresar al sistema</button> 
        </form> 
        <?php if (isset($_GET['error'])): ?> 
            <p style="color: #e74c3c; margin-top: 15px;">Credenciales incorrectas</p> 
        <?php endif; ?> 
    </div> 
</body> 
</html> 
