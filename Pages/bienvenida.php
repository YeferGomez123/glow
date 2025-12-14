<?php
session_start();

// Si el usuario no ha iniciado sesión, lo redirigimos al login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

// Obtenemos el nombre del usuario de la sesión para mostrarlo
$nombreUsuario = htmlspecialchars($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido/a a Glow Show Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --neon-cyan: #00fff7;
            --neon-magenta: #ff00ff;
            --neon-yellow: #ffff00;
            --neon-green: #39ff14;
            --neon-orange: #ff6600;
            --neon-pink: #ff10f0;
            --dark-bg: #0a0a0a;
            --dark-card: #141414;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            background: var(--dark-bg);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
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
            width: 250px;
            height: 250px;
            border-radius: 50%;
            opacity: 0.15;
            animation: floatNeon 15s ease-in-out infinite;
            filter: blur(80px);
            z-index: 1;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 5%;
            background: var(--neon-cyan);
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            bottom: 10%;
            right: 10%;
            background: var(--neon-magenta);
            animation-delay: 5s;
        }

        .floating-element:nth-child(3) {
            top: 50%;
            right: 30%;
            background: var(--neon-green);
            animation-delay: 10s;
        }

        .floating-element:nth-child(4) {
            bottom: 30%;
            left: 20%;
            background: var(--neon-pink);
            animation-delay: 7s;
        }

        @keyframes floatNeon {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            33% { 
                transform: translate(50px, -50px) scale(1.3);
            }
            66% { 
                transform: translate(-40px, 40px) scale(0.9);
            }
        }

        /* PARTICLES */
        .particle {
            position: fixed;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            animation: particleFloat 4s ease-in-out infinite;
        }

        .particle:nth-child(5) {
            top: 20%;
            left: 15%;
            background: var(--neon-yellow);
            box-shadow: 0 0 15px var(--neon-yellow);
            animation-delay: 0s;
        }

        .particle:nth-child(6) {
            top: 70%;
            left: 80%;
            background: var(--neon-cyan);
            box-shadow: 0 0 15px var(--neon-cyan);
            animation-delay: 1s;
        }

        .particle:nth-child(7) {
            top: 40%;
            left: 70%;
            background: var(--neon-magenta);
            box-shadow: 0 0 15px var(--neon-magenta);
            animation-delay: 2s;
        }

        .particle:nth-child(8) {
            top: 60%;
            left: 25%;
            background: var(--neon-green);
            box-shadow: 0 0 15px var(--neon-green);
            animation-delay: 1.5s;
        }

        @keyframes particleFloat {
            0%, 100% { 
                transform: translateY(0) scale(1);
                opacity: 0.7;
            }
            50% { 
                transform: translateY(-40px) scale(1.5);
                opacity: 1;
            }
        }

        .welcome-container {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            padding: 4rem 3rem;
            border-radius: 30px;
            border: 3px solid var(--neon-cyan);
            text-align: center;
            box-shadow: 
                0 0 50px rgba(0, 255, 247, 0.5),
                0 0 100px rgba(0, 255, 247, 0.3),
                inset 0 0 40px rgba(0, 255, 247, 0.05);
            max-width: 800px;
            width: 100%;
            position: relative;
            z-index: 10;
            animation: slideInScale 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes slideInScale {
            0% {
                transform: translateY(-100px) scale(0.5);
                opacity: 0;
            }
            100% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .welcome-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green), var(--neon-cyan));
            background-size: 200% 100%;
            animation: borderFlow 3s linear infinite;
        }

        @keyframes borderFlow {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        /* DECORATIVE ICON */
        .welcome-icon {
            font-size: 5rem;
            margin-bottom: 2rem;
            animation: iconRotate 10s linear infinite, iconPulse 3s ease-in-out infinite;
            display: inline-block;
        }

        .welcome-icon i {
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 0 30px var(--neon-cyan));
        }

        @keyframes iconRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes iconPulse {
            0%, 100% { 
                transform: scale(1);
                filter: brightness(1);
            }
            50% { 
                transform: scale(1.1);
                filter: brightness(1.5);
            }
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            color: var(--neon-cyan);
            text-shadow: 
                0 0 20px var(--neon-cyan),
                0 0 40px var(--neon-cyan),
                0 0 60px var(--neon-cyan);
            margin-bottom: 1rem;
            letter-spacing: 4px;
            animation: glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
                text-shadow: 
                    0 0 20px var(--neon-cyan),
                    0 0 40px var(--neon-cyan);
            }
            50% {
                text-shadow: 
                    0 0 30px var(--neon-cyan),
                    0 0 60px var(--neon-cyan),
                    0 0 90px var(--neon-cyan);
            }
        }

        .username {
            color: var(--neon-magenta);
            text-shadow: 
                0 0 15px var(--neon-magenta),
                0 0 30px var(--neon-magenta);
            animation: colorShift 4s infinite;
        }

        @keyframes colorShift {
            0%, 100% {
                color: var(--neon-magenta);
                text-shadow: 
                    0 0 15px var(--neon-magenta),
                    0 0 30px var(--neon-magenta);
            }
            33% {
                color: var(--neon-cyan);
                text-shadow: 
                    0 0 15px var(--neon-cyan),
                    0 0 30px var(--neon-cyan);
            }
            66% {
                color: var(--neon-green);
                text-shadow: 
                    0 0 15px var(--neon-green),
                    0 0 30px var(--neon-green);
            }
        }

        p {
            font-size: 1.4rem;
            color: #ccc;
            margin-bottom: 3rem;
            font-weight: 600;
            letter-spacing: 1px;
            line-height: 1.8;
        }

        .actions {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1.3rem 2.5rem;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 800;
            font-size: 1.1rem;
            border: 3px solid;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.5s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 0;
        }

        .btn-primary {
            background: transparent;
            color: var(--neon-magenta);
            border-color: var(--neon-magenta);
            text-shadow: 0 0 10px var(--neon-magenta);
            box-shadow: 0 0 30px rgba(255, 0, 255, 0.4);
        }

        .btn-primary::before {
            background: var(--neon-magenta);
        }

        .btn-primary:hover {
            color: var(--dark-bg);
            text-shadow: none;
            box-shadow: 
                0 0 50px rgba(255, 0, 255, 0.7),
                0 0 80px rgba(255, 0, 255, 0.5);
            transform: translateY(-8px) scale(1.05);
        }

        .btn-secondary {
            background: transparent;
            color: var(--neon-cyan);
            border-color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.4);
        }

        .btn-secondary::before {
            background: var(--neon-cyan);
        }

        .btn-secondary:hover {
            color: var(--dark-bg);
            text-shadow: none;
            box-shadow: 
                0 0 50px rgba(0, 255, 247, 0.7),
                0 0 80px rgba(0, 255, 247, 0.5);
            transform: translateY(-8px) scale(1.05);
        }

        .btn i {
            font-size: 1.3rem;
            transition: transform 0.3s;
        }

        .btn:hover i {
            transform: scale(1.2) rotate(10deg);
        }

        /* DIVIDER LINE */
        .divider {
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-magenta), transparent);
            margin: 2rem auto;
            box-shadow: 0 0 15px var(--neon-magenta);
            animation: dividerGlow 2s ease-in-out infinite;
        }

        @keyframes dividerGlow {
            0%, 100% {
                box-shadow: 0 0 15px var(--neon-magenta);
            }
            50% {
                box-shadow: 0 0 30px var(--neon-magenta);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .welcome-container {
                padding: 3rem 2rem;
            }

            h2 {
                font-size: 2rem;
                letter-spacing: 2px;
            }

            p {
                font-size: 1.1rem;
            }

            .welcome-icon {
                font-size: 4rem;
            }

            .actions {
                flex-direction: column;
                gap: 1rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
                padding: 1.2rem 2rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-container {
                padding: 2rem 1.5rem;
            }

            h2 {
                font-size: 1.6rem;
                letter-spacing: 1px;
            }

            p {
                font-size: 1rem;
            }

            .welcome-icon {
                font-size: 3rem;
            }

            .btn {
                padding: 1rem 1.5rem;
                font-size: 0.9rem;
            }
        }

        /* SPARKLES ANIMATION */
        .sparkle {
            position: absolute;
            font-size: 1.5rem;
            animation: sparkleFloat 3s ease-in-out infinite;
            pointer-events: none;
        }

        .sparkle:nth-child(1) {
            top: 10%;
            left: 10%;
            color: var(--neon-yellow);
            text-shadow: 0 0 15px var(--neon-yellow);
            animation-delay: 0s;
        }

        .sparkle:nth-child(2) {
            top: 15%;
            right: 15%;
            color: var(--neon-cyan);
            text-shadow: 0 0 15px var(--neon-cyan);
            animation-delay: 0.5s;
        }

        .sparkle:nth-child(3) {
            bottom: 20%;
            left: 15%;
            color: var(--neon-green);
            text-shadow: 0 0 15px var(--neon-green);
            animation-delay: 1s;
        }

        .sparkle:nth-child(4) {
            bottom: 15%;
            right: 20%;
            color: var(--neon-pink);
            text-shadow: 0 0 15px var(--neon-pink);
            animation-delay: 1.5s;
        }

        @keyframes sparkleFloat {
            0%, 100% { 
                transform: translateY(0) scale(1);
                opacity: 0.6;
            }
            50% { 
                transform: translateY(-25px) scale(1.4);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <!-- Elementos flotantes decorativos en el fondo -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <!-- Partículas pequeñas para el efecto visual dinámico -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <!-- Contenedor principal del mensaje de bienvenida -->
    <div class="welcome-container">

        <!-- Brillos decorativos -->
        <span class="sparkle">✨</span>
        <span class="sparkle">💎</span>
        <span class="sparkle">⚡</span>
        <span class="sparkle">🌟</span>

        <!-- Ícono central -->
        <div class="welcome-icon">
            <i class="fas fa-gem"></i> <!-- Ícono de Font Awesome -->
        </div>

        <!-- Mensaje de bienvenida personalizado -->
        <h2>¡BIENVENIDO/A, <span class="username"><?php echo $nombreUsuario; ?></span>!</h2>
        
        <!-- Línea divisoria -->
        <div class="divider"></div>
        
        <!-- Texto de mensaje descriptivo -->
        <p>Nos alegra tenerte de vuelta.<br>¿Qué te gustaría hacer ahora?</p>
        
        <!-- Botones de acciones rápidas -->
        <div class="actions">
            <!-- Botón para ir al catálogo -->
            <a href="productx.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i>
                Ver Catálogo
            </a>

            <!-- Botón para ir al inicio -->
            <a href="index.html" class="btn btn-secondary">
                <i class="fas fa-home"></i>
                Página Principal
            </a>

            <!-- Botón para cerrar sesión -->
            <a href="logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesión
            </a>
        </div>
    </div>

    <script>
        // Efecto de movimiento tipo parallax para las partículas según el movimiento del mouse
        document.addEventListener('mousemove', (e) => {
            const particles = document.querySelectorAll('.particle');
            const mouseX = e.clientX / window.innerWidth;   // Porcentaje horizontal del mouse
            const mouseY = e.clientY / window.innerHeight;  // Porcentaje vertical del mouse
            
            particles.forEach((particle, index) => {
                const speed = (index + 1) * 15; // Velocidad variable por índice
                const x = (mouseX - 0.5) * speed;
                const y = (mouseY - 0.5) * speed;
                particle.style.transform = `translate(${x}px, ${y}px)`; // Movimiento aplicado
            });
        });

        // Efecto visual de "cargando" cuando se hace clic en cualquier botón
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!this.classList.contains('loading')) {  // Evita que se aplique dos veces
                    const originalContent = this.innerHTML; // Guarda el contenido original del botón
                    this.classList.add('loading');          // Agrega clase visual
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> CARGANDO...'; // Reemplaza con spinner
                }
            });
        });

        // Animación inicial al cargar la página
        window.addEventListener('load', () => {
            const container = document.querySelector('.welcome-container');
            container.style.transform = 'scale(1)'; // Efecto de entrada
            
            // Crea partículas decorativas tipo explosión al entrar
            setTimeout(() => {
                for (let i = 0; i < 20; i++) {
                    createEntranceParticle();
                }
            }, 500);
        });

        // Función que genera partículas animadas al cargar la página
        function createEntranceParticle() {
            const colors = ['#00fff7', '#ff00ff', '#39ff14', '#ffff00']; // Colores posibles
            const particle = document.createElement('div'); // Crea el elemento
            
            // Estilos iniciales del punto de luz
            particle.style.position = 'fixed';
            particle.style.width = '8px';
            particle.style.height = '8px';
            particle.style.borderRadius = '50%';
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            particle.style.left = '50%';
            particle.style.top = '50%';
            particle.style.pointerEvents = 'none';
            particle.style.zIndex = '9998';
            particle.style.boxShadow = `0 0 15px ${particle.style.background}`;
            
            document.body.appendChild(particle); // Agrega la partícula al documento
            
            // Movimiento aleatorio
            const angle = Math.random() * Math.PI * 2;
            const distance = 200 + Math.random() * 300;
            const duration = 1 + Math.random() * 1;
            
            // Animación de salida desde el centro hacia afuera
            particle.animate([
                { 
                    transform: 'translate(-50%, -50%) scale(1)',
                    opacity: 1
                },
                { 
                    transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px) scale(0)`,
                    opacity: 0
                }
            ], {
                duration: duration * 1000,
                easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
            });

            // Se elimina cuando termina la animación
            setTimeout(() => particle.remove(), duration * 1000);
        }

        // Interacción visual del ícono de diamante
        const icon = document.querySelector('.welcome-icon');

        icon.addEventListener('mouseenter', () => {
            icon.style.transform = 'scale(1.3) rotate(20deg)'; // Efecto al pasar el mouse
        });
        
        icon.addEventListener('mouseleave', () => {
            icon.style.transform = 'scale(1) rotate(0deg)'; // Regresa a su estado normal
        });
    </script>
</body>
</html>
