<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['jerarquia'] = $user['jerarquia'];
        
        if ($user['jerarquia'] == 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: usuario.php');
        }
        exit();
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistema CGT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        
        /* Header con logo */
        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            margin-bottom: 20px;
        }
        
        .logo-right {
            height: 100px;
            width: auto;
        }
        
        /* Contenedor principal */
        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            text-align: center;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Logo circular con animación */
        .logo-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            animation: float 3s ease-in-out infinite;
            border: 4px solid white;
        }
        
        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
            100% {
                transform: translateY(0px);
            }
        }
        
        /* Título */
        h2 {
            color: #1d1d1f;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
            letter-spacing: -0.5px;
        }
        
        /* Formulario */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #1d1d1f;
            font-weight: 500;
            font-size: 14px;
        }
        
        .input-container {
            position: relative;
        }
        
        input {
            width: 100%;
            padding: 15px 15px;
            border: 1px solid #d2d2d7;
            border-radius: 12px;
            font-size: 16px;
            background-color: #f5f5f7;
            transition: all 0.3s ease;
        }
        
        input:focus {
            outline: none;
            border-color: #007AFF;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #007AFF;
            cursor: pointer;
            font-size: 14px;
        }
        
        /* Botón */
        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #007AFF 0%, #0056CC 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            background: linear-gradient(135deg, #0056CC 0%, #0040A0 100%);
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(0, 122, 255, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
            box-shadow: 0 3px 8px rgba(0, 122, 255, 0.3);
        }
        
        /* Mensaje de error */
        .error-message {
            background-color: rgba(255, 59, 48, 0.1);
            color: #FF3B30;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(255, 59, 48, 0.2);
        }
        
        /* Efectos de vidrio esmerilado */
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 20px;
            }
            
            .logo-circle {
                width: 100px;
                height: 100px;
            }
            
            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div></div> <!-- Espacio vacío para equilibrar -->
        <img src="img/logo_1.png" alt="Logo Policia Estatal" class="logo-right">
    </div>
    
    <div class="login-container glass-effect">
        <div class="logo-circle">
            <img src="img/logo_2.png" alt="Logo Login">
        </div>
        
        <h2>Sistema Estatus De Capacitación CGT</h2>
        
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        
        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <div class="input-container">
                    <input type="text" id="username" name="username" required placeholder="Ingresa tu usuario">
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" required placeholder="Ingresa tu contraseña">
                    <button type="button" class="password-toggle" id="togglePassword">Mostrar</button>
                </div>
            </div>
            
            <button type="submit" class="login-btn">Ingresar</button>
        </form>
    </div>

    <script>
        // Toggle para mostrar/ocultar contraseña
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Cambiar el texto del botón
            this.textContent = type === 'password' ? 'Mostrar' : 'Ocultar';
        });
        
        // Efecto de enfoque en los campos de entrada
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
    </script>
</body>
</html>