<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Pago | GLOW RIDERS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-cyan: #00fff7;
            --neon-magenta: #ff00ff;
            --neon-yellow: #ffff00;
            --neon-green: #39ff14;
            --neon-orange: #ff6600;
            --neon-blue: #0ff;
            --dark-bg: #0a0a0a;
            --dark-secondary: #1a1a1a;
            --dark-card: #141414;
            --shadow-neon: 0 0 30px rgba(0, 255, 247, 0.5);
            --shadow-neon-hover: 0 0 50px rgba(0, 255, 247, 0.8);
            --border-radius: 15px;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Rajdhani', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            background: var(--dark-bg);
            padding: 20px;
            position: relative;
            overflow-x: hidden;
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

        /* SCANLINES EFFECT */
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

        /* FLOATING ELEMENTS NEÓN */
        .floating-element {
            position: fixed;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            opacity: 0.15;
            animation: floatNeon 10s ease-in-out infinite;
            filter: blur(60px);
            pointer-events: none;
            z-index: 1;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 5%;
            background: var(--neon-cyan);
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            right: 10%;
            background: var(--neon-magenta);
            animation-delay: 3s;
        }

        .floating-element:nth-child(3) {
            bottom: 15%;
            left: 50%;
            background: var(--neon-green);
            animation-delay: 6s;
        }

        @keyframes floatNeon {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-40px) scale(1.3); }
        }

        .contenedor-pago { 
            display: flex; 
            gap: 40px; 
            background: rgba(20, 20, 20, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 50px; 
            border-radius: var(--border-radius);
            border: 2px solid var(--neon-cyan);
            box-shadow: 
                0 0 30px rgba(0, 255, 247, 0.3),
                inset 0 0 30px rgba(0, 255, 247, 0.05);
            width: 100%;
            max-width: 1000px;
            position: relative;
            z-index: 10;
        }

        .contenedor-pago::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green));
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .formulario-pago { 
            width: 60%;
        }

        .formulario-pago h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--neon-cyan);
            margin-bottom: 30px;
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan);
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .resumen-pedido { 
            width: 40%;
            background: rgba(26, 26, 26, 0.8);
            padding: 30px; 
            border-radius: var(--border-radius);
            border: 2px solid var(--neon-magenta);
            box-shadow: 
                0 0 20px rgba(255, 0, 255, 0.2),
                inset 0 0 20px rgba(255, 0, 255, 0.05);
        }

        .resumen-pedido h3 { 
            font-family: 'Orbitron', sans-serif;
            text-align: center; 
            border-bottom: 2px solid var(--neon-magenta);
            padding-bottom: 15px; 
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--neon-magenta);
            text-shadow: 0 0 10px var(--neon-magenta);
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        #lista-resumen { 
            list-style: none; 
            padding: 0; 
        }

        #lista-resumen li { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 15px; 
            font-size: 16px;
            color: #ccc;
            padding: 10px;
            background: rgba(0, 255, 247, 0.03);
            border-radius: 8px;
            border-left: 3px solid var(--neon-cyan);
        }

        #total-resumen { 
            text-align: right; 
            font-weight: 800; 
            font-size: 1.5rem; 
            margin-top: 25px; 
            color: var(--neon-magenta);
            text-shadow: 0 0 15px var(--neon-magenta);
            padding: 20px;
            background: rgba(255, 0, 255, 0.05);
            border-radius: 10px;
            border: 2px solid var(--neon-magenta);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        form { 
            display: flex; 
            flex-direction: column; 
        }

        label { 
            margin-bottom: 8px; 
            font-weight: 600;
            color: var(--neon-cyan);
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        input { 
            width: 100%; 
            padding: 15px; 
            margin-bottom: 20px; 
            border-radius: 10px; 
            border: 2px solid var(--neon-cyan);
            background: rgba(0, 255, 247, 0.05);
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            transition: var(--transition);
            box-shadow: inset 0 0 10px rgba(0, 255, 247, 0.1);
        }

        input:focus {
            outline: none;
            border-color: var(--neon-magenta);
            background: rgba(255, 0, 255, 0.05);
            box-shadow: 
                0 0 20px rgba(255, 0, 255, 0.3),
                inset 0 0 15px rgba(255, 0, 255, 0.1);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .input-grupo { 
            display: flex; 
            gap: 15px; 
        }

        .input-grupo > div { 
            flex: 1; 
        }

        button[type="submit"] { 
            width: 100%; 
            padding: 18px; 
            background: transparent;
            border: 3px solid var(--neon-cyan);
            color: var(--neon-cyan);
            border-radius: 12px;
            font-size: 1.1rem; 
            font-weight: 800;
            cursor: pointer; 
            margin-top: 15px;
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 0 20px rgba(0, 255, 247, 0.3),
                inset 0 0 20px rgba(0, 255, 247, 0.1);
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--neon-cyan);
            transition: left 0.5s;
            z-index: -1;
        }

        button[type="submit"]:hover::before {
            left: 0;
        }

        button[type="submit"]:hover {
            color: var(--dark-bg);
            box-shadow: 
                0 0 30px var(--neon-cyan),
                0 0 50px var(--neon-cyan);
            transform: translateY(-3px);
        }

        button[type="submit"]:active {
            transform: translateY(-1px);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 968px) {
            .contenedor-pago {
                flex-direction: column;
                padding: 30px;
            }

            .formulario-pago,
            .resumen-pedido {
                width: 100%;
            }

            .formulario-pago h2 {
                font-size: 1.5rem;
            }

            .input-grupo {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .contenedor-pago {
                padding: 20px;
            }

            .formulario-pago h2 {
                font-size: 1.3rem;
            }

            input,
            button[type="submit"] {
                padding: 12px;
            }
        }

        /* LOADING ANIMATION */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 10, 10, 0.95);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            backdrop-filter: blur(10px);
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(0, 255, 247, 0.3);
            border-top: 4px solid var(--neon-cyan);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.5);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* INPUT ICONS */
        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--neon-cyan);
            opacity: 0.5;
            pointer-events: none;
        }

        .input-with-icon input {
            padding-right: 45px;
        }
    </style>
</head>
<body>
    <!-- FLOATING ELEMENTS -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <!-- LOADING OVERLAY -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="contenedor-pago">
        <div class="formulario-pago">
            <h2><i class="fas fa-credit-card"></i>Información de Pago</h2>
            <form action="index.php?route=procesarPago" method="POST">
                <label for="nombre"><i class="fas fa-user"></i> Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre en la tarjeta" required>
                
                <label for="email_cliente"><i class="fas fa-envelope"></i> Correo electrónico:</label>
                <input type="email" id="email_cliente" name="email_cliente" placeholder="Para enviarte el resumen del pedido" required>
                
                <label for="numero_tarjeta"><i class="fas fa-credit-card"></i> Número de Tarjeta:</label>
                <input type="text" id="numero_tarjeta" name="numero_tarjeta" placeholder="0000 0000 0000 0000" maxlength="16" required>

                <div class="input-grupo">
                    <div>
                        <label for="fecha_expiracion"><i class="fas fa-calendar"></i> Expira (MM/AA):</label>
                        <input type="text" id="fecha_expiracion" name="fecha_expiracion" placeholder="MM/AA" maxlength="5" required>
                    </div>
                    <div>
                        <label for="cvv"><i class="fas fa-lock"></i> CVV:</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4" required>
                    </div>
                </div>

                <input type="hidden" name="total_pago" id="total_pago_input">
                <button type="submit"><i class="fas fa-bolt me-2"></i>Finalizar Compra</button>
            </form>
        </div>

        <div class="resumen-pedido">
            <h3><i class="fas fa-shopping-bag"></i> Resumen del Pedido</h3>
            <ul id="lista-resumen"></ul>
            <div id="total-resumen"></div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const listaResumen = document.getElementById('lista-resumen');
        const totalResumen = document.getElementById('total-resumen');
        const totalPagoInput = document.getElementById('total_pago_input');
        const carrito = JSON.parse(localStorage.getItem('carrito')) || [];
        const total = localStorage.getItem('totalCompra') || 0;

        if (carrito.length > 0) {
            carrito.forEach(producto => {
                const li = document.createElement('li');
                li.innerHTML = `<span>${producto.nombre} (x${producto.cantidad})</span>`;
                listaResumen.appendChild(li);
            });
        }
        const totalNumerico = parseFloat(total);
        totalResumen.textContent = `Total a Pagar: $${totalNumerico.toLocaleString('es-CO')}`;
        totalPagoInput.value = totalNumerico;
        
        // ===== LÍNEAS AÑADIDAS =====
        // Creamos un nuevo campo oculto para el detalle del carrito
        const carritoInput = document.createElement('input');
        carritoInput.type = 'hidden';
        carritoInput.name = 'carrito_json';
        // Convertimos el array de productos a un string JSON para enviarlo
        carritoInput.value = JSON.stringify(carrito); 
        // Lo añadimos al formulario
        document.querySelector('.formulario-pago form').appendChild(carritoInput);
        
        // --- LÓGICA DE VALIDACIÓN DE CAMPOS ---
        document.getElementById('fecha_expiracion').addEventListener('input', function(e) {
            let input = e.target.value.replace(/\D/g, '').substring(0, 4);
            let month = input.substring(0, 2);
            let year = input.substring(2, 4);
            e.target.value = input.length > 2 ? `${month}/${year}` : month;
        });

        document.getElementById('nombre').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[0-9]/g, '');
        });

        document.getElementById('numero_tarjeta').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        // Form submission with loading animation
        document.querySelector('form').addEventListener('submit', function(e) {
            document.getElementById('loadingOverlay').style.display = 'flex';
        });

        // Hide loading overlay on page load
        setTimeout(() => {
            document.getElementById('loadingOverlay').style.display = 'none';
        }, 500);
    });
    </script>
</body>
</html>