<!DOCTYPE html> 
<html lang="es"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="../gPro/gpro.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <style> 
        .gpro-login-container { 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%); 
        } 
        .gpro-login-card { 
            width: 100%; 
            max-width: 400px; 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.2); 
            overflow: hidden; 
        } 
        .gpro-login-header { 
            background: linear-gradient(135deg, #3949ab, #283593); 
            color: white; 
            padding: 40px 30px; 
            text-align: center; 
        } 
        .gpro-login-icon { 
            font-size: 64px; 
            margin-bottom: 20px; 
        } 
        .gpro-login-body { 
            padding: 40px 30px; 
        } 
    </style> 
</head> 
<body> 
    <div class="gpro-login-container"> 
        <div class="gpro-login-card"> 
            <div class="gpro-login-header"> 
                <div class="gpro-login-icon">??</div> 
                <h1>Ignum Lotus IQ</h1> 
            </div> 
            <div class="gpro-login-body"> 
                <form method="POST" action="auth.php"> 
                    <div class="gpro-form-group"> 
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Usuario</label> 
                        <input type="text" name="usuario" class="gpro-input" placeholder="Ingrese su usuario" required autofocus> 
                    </div> 
                    <div class="gpro-form-group"> 
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Contrase¤a</label> 
                        <input type="password" name="password" class="gpro-input" placeholder="Ingrese su contrase¤a" required> 
                    </div> 
                    <button type="submit" class="gpro-btn" style="width: 100%; margin-top: 20px;"> 
                        <i class="fas fa-sign-in-alt"></i> Ingresar al sistema</button> 
                </form> 
                <?php if (isset(\$_GET['error'])): ?> 
                    <div style="margin-top: 20px; padding: 15px; background: #ffebee; color: #c62828; border-radius: 8px; text-align: center;"> 
                        <i class="fas fa-exclamation-circle"></i> Credenciales incorrectas</div> 
                <?php endif; ?> 
                <div style="margin-top: 30px; text-align: center; color: #666; font-size: 0.9rem;"> 
                </div> 
            </div> 
        </div> 
    </div> 
</body> 
</html> 
                <div style="margin-top: 20px; text-align: center;"> 
                    <a href="../dxCorInv/procesador_principal.php?demo=true" style="color: #666; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;"> 
                        <i class="fas fa-eye"></i> Ver demostraci¢n sin login 
                    </a> 
                </div> 
            </div> 
        </div> 
    </div> 
</body> 
</html> 
