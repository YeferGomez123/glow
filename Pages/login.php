<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Riders - Inicia sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --neon-cyan: #00fff7;
            --neon-magenta: #ff00ff;
            --neon-yellow: #ffff00;
            --neon-green: #39ff14;
            --dark-bg: #0a0a0a;
            --dark-secondary: #1a1a1a;
            --dark-card: #141414;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Rajdhani', sans-serif;
        }

        body {
            background: var(--dark-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* GRID BACKGROUND */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(90deg, rgba(0, 255, 247, 0.03) 1px, transparent 1px),
                linear-gradient(rgba(0, 255, 247, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            pointer-events: none;
        }

        /* SCANLINES */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(
                0deg,
                rgba(0, 0, 0, 0.1),
                rgba(0, 0, 0, 0.1) 1px,
                transparent 1px,
                transparent 2px
            );
            pointer-events: none;
            z-index: 9999;
            opacity: 0.1;
        }

        /* FLOATING ELEMENTS */
        .floating-element {
            position: fixed;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            opacity: 0.2;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 10%;
            background: var(--neon-cyan);
            animation: float1 8s ease-in-out infinite;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            right: 10%;
            background: var(--neon-magenta);
            animation: float2 10s ease-in-out infinite;
        }

        .floating-element:nth-child(3) {
            bottom: 10%;
            left: 50%;
            background: var(--neon-green);
            animation: float3 12s ease-in-out infinite;
        }

        @keyframes float1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.2); }
        }

        @keyframes float2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-40px, 40px) scale(1.3); }
        }

        @keyframes float3 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -20px) scale(1.1); }
        }

        /* CONTAINER */
        .container {
            background: rgba(20, 20, 20, 0.95);
            backdrop-filter: blur(20px);
            border: 2px solid var(--neon-cyan);
            border-radius: 20px;
            width: 100%;
            max-width: 1000px;
            display: flex;
            box-shadow: 
                0 0 40px rgba(0, 255, 247, 0.4),
                inset 0 0 40px rgba(0, 255, 247, 0.05);
            overflow: hidden;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--neon-cyan), var(--neon-magenta), transparent);
            animation: borderAnimation 3s linear infinite;
        }

        @keyframes borderAnimation {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .form-section, .info-section {
            flex: 1;
            padding: 40px;
            min-width: 300px;
            color: #fff;
        }

        .form-section {
            border-right: 1px solid rgba(0, 255, 247, 0.3);
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            margin-bottom: 20px;
            color: var(--neon-cyan);
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan);
            letter-spacing: 2px;
            font-weight: 900;
        }

        label {
            font-weight: 600;
            margin-top: 15px;
            display: block;
            color: #ccc;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }

        input[type="email"], 
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-top: 8px;
            border-radius: 10px;
            border: 2px solid rgba(0, 255, 247, 0.3);
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
            font-size: 1rem;
            transition: var(--transition);
            font-family: 'Rajdhani', sans-serif;
        }

        input[type="email"]:focus, 
        input[type="password"]:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 20px rgba(0, 255, 247, 0.4);
            background: rgba(0, 0, 0, 0.7);
        }

        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .button {
            margin-top: 20px;
            width: 100%;
            background: transparent;
            border: 3px solid var(--neon-cyan);
            color: var(--neon-cyan);
            padding: 14px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            font-family: 'Rajdhani', sans-serif;
        }

        .button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--neon-cyan);
            transition: left 0.4s;
            z-index: -1;
        }

        .button:hover::before {
            left: 0;
        }

        .button:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 25px rgba(0, 255, 247, 0.6);
            transform: translateY(-2px);
        }

        .button[type="submit"] {
            border-color: var(--neon-magenta);
            color: var(--neon-magenta);
        }

        .button[type="submit"]::before {
            background: var(--neon-magenta);
        }

        .button[type="submit"]:hover {
            box-shadow: 0 0 25px rgba(255, 0, 255, 0.6);
        }

        .button[style*="6c757d"] {
            border-color: #6c757d;
            color: #6c757d;
        }

        .button[style*="6c757d"]::before {
            background: #6c757d;
        }

        .button[style*="6c757d"]:hover {
            box-shadow: 0 0 20px rgba(108, 117, 125, 0.6);
        }

        .info-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(135deg, rgba(0, 255, 247, 0.05) 0%, rgba(255, 0, 255, 0.05) 100%);
        }

        .info-section h1 {
            color: var(--neon-magenta);
            text-shadow: 
                0 0 10px var(--neon-magenta),
                0 0 20px var(--neon-magenta);
        }

        .info-section ul {
            list-style: none;
            padding-left: 0;
            margin: 30px 0;
        }

        .info-section li {
            margin-bottom: 20px;
            color: #ccc;
            font-size: 1.1rem;
            padding-left: 30px;
            position: relative;
            line-height: 1.6;
        }

        .info-section li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: var(--neon-cyan);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--neon-cyan);
        }

        .error {
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            padding: 14px;
            margin-bottom: 20px;
            border: 2px solid #dc3545;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            width: 100%;
            box-shadow: 0 0 20px rgba(220, 53, 69, 0.3);
            animation: errorPulse 2s ease-in-out infinite;
        }

        @keyframes errorPulse {
            0%, 100% { 
                box-shadow: 0 0 20px rgba(220, 53, 69, 0.3);
            }
            50% { 
                box-shadow: 0 0 30px rgba(220, 53, 69, 0.5);
            }
        }

        @media (max-width: 768px) {
            .form-section {
                border-right: none;
                border-bottom: 1px solid rgba(0, 255, 247, 0.3);
            }

            h1 {
                font-size: 1.5rem;
            }

            .container {
                margin: 20px 10px;
            }
        }
    </style>
</head>
<body>
    <!-- ----------------------------------------------------------
         ELEMENTOS DECORATIVOS FLOTANTES
         Estos <div> tienen efectos visuales para animaciones o fondo.
    ----------------------------------------------------------- -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <!-- ----------------------------------------------------------
         CONTENEDOR PRINCIPAL QUE DIVIDE LA PANTALLA EN DOS SECCIONES:
         - La sección izquierda: formulario de inicio de sesión
         - La sección derecha: información para nuevos usuarios
    ----------------------------------------------------------- -->
    <div class="container">

        <!-- ------------------------------------------------------
             SECCIÓN DEL FORMULARIO DE LOGIN
        ------------------------------------------------------- -->
        <div class="form-section">
            <h1><i class="fas fa-bolt"></i> Inicia sesión en Glow Riders</h1>
            
            <?php
            // -----------------------------------------------------------------
            // BLOQUE PHP DENTRO DEL HTML PARA MOSTRAR ERRORES DE LOGIN
            // Los errores llegan por URL usando ?error=1 o ?error=2
            //  error=1 → contraseña incorrecta
            //  error=2 → el correo no existe en la base de datos
            // -----------------------------------------------------------------
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 1) {
                    // Muestra error de contraseña incorrecta
                    echo "<div class='error'><i class='fas fa-exclamation-triangle'></i> Contraseña incorrecta. Intenta de nuevo.</div>";
                } elseif ($_GET['error'] == 2) {
                    // Muestra error indicando que no se encontró el usuario
                    echo "<div class='error'><i class='fas fa-exclamation-triangle'></i> Usuario no encontrado. Verifica tus datos.</div>";
                }
            }
            ?>

            <!-- ------------------------------------------------------
                 FORMULARIO DE INICIO DE SESIÓN
                 - method="POST": Envía los datos al servidor
                 - action="login_hanlder.php": Archivo que procesa el login
                 - onsubmit="return validarFormulario();": Ejecuta validación antes de enviar
            ------------------------------------------------------- -->
            <form method="POST" action="login_hanlder.php" onsubmit="return validarFormulario();">

                <!-- Campo de correo -->
                <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
                <input type="email" id="email" name="email" required>

                <!-- Campo de contraseña -->
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" id="password" name="password" required>

                <!-- Botón para enviar el formulario -->
                <button type="submit" class="button"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</button>
            </form>

            <!-- ------------------------------------------------------
                 ENLACE PARA RECUPERAR CONTRASEÑA
                 Se muestra como un botón gris
            ------------------------------------------------------- -->
            <a href="recuperar.php" class="button" style="background: transparent; border-color: #6c757d; color: #6c757d;">
                <i class="fas fa-key"></i> Restablecer Contraseña
            </a>
        </div>

        <!-- ------------------------------------------------------
             SECCIÓN DERECHA: INFORMACIÓN PARA NUEVOS USUARIOS
             Explica los beneficios de registrarse
        ------------------------------------------------------- -->
        <div class="info-section">
            <h1><i class="fas fa-star"></i> ¿Nuevo en Glow RIDERS?</h1>

            <ul>
                <li>🔍 Haz seguimiento de tus pedidos fácilmente</li>
                <li>💾 Guarda tus datos para compras rápidas</li>
                <li>💬 Accede a devoluciones y soporte online</li>
            </ul>

            <!-- Botón para registrarse -->
            <a href="registro.php" class="button"><i class="fas fa-user-plus"></i> Crear cuenta</a>
        </div>
    </div>

    <!-- ------------------------------------------------------------
         SCRIPT DE VALIDACIÓN DEL FORMULARIO
         Aquí puedes agregar reglas extras si lo necesitas.
         Actualmente siempre devuelve true para permitir el envío.
    ------------------------------------------------------------- -->
    <script>
        function validarFormulario() {
            // La función está lista por si deseas agregar validaciones extras.
            // Al devolver TRUE, permite que el formulario se envíe normalmente.
            return true; 
        }
    </script>
</body>
</html>
