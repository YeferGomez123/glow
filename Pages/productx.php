<?php
// Pages/productx.php (Versión Definitiva con Estilo Neón)

// 1. Incluye la conexión a la BD y el Modelo.
include_once __DIR__ . '/../config/conexion.php'; 
include_once __DIR__ . '/../models/ProductoModel.php';

// 2. Inicializa el Modelo.
$productoModel = new ProductoModel($conn);

// 3. Llama al método para obtener los productos de la BD.
// ESTA ES LA ÚNICA ASIGNACIÓN DE DATOS.
$productos = $productoModel->obtenerCatalogoPrincipal(); 

// --- FIN DE LA LÓGICA PHP ---

// 4. (Opcional) Agrega una verificación para asegurar que haya productos
if (empty($productos)) {
    echo '<p style="text-align: center; margin-top: 50px; color: var(--neon-cyan);">No hay productos disponibles en el catálogo.</p>';
    // Si la lista está vacía, no se ejecuta el bucle de abajo.
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo GLOW RIDERS - Gear de Alto Rendimiento</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
            background: var(--dark-bg);
            color: #fff;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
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
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.2;
            animation: floatNeon 8s ease-in-out infinite;
            filter: blur(40px);
            pointer-events: none;
            z-index: 1;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 10%;
            background: var(--neon-cyan);
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 20%;
            right: 10%;
            background: var(--neon-magenta);
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            bottom: 10%;
            left: 15%;
            background: var(--neon-green);
            animation-delay: 4s;
        }

        @keyframes floatNeon {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-30px) scale(1.2); }
        }

        /* HEADER NEÓN */
        header {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--neon-cyan);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.3);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 30px;
        }

        header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--neon-cyan);
            letter-spacing: 3px;
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan),
                0 0 30px var(--neon-cyan);
            animation: glow 2s ease-in-out infinite alternate;
            margin: 0;
        }

        @keyframes glow {
            from {
                text-shadow: 
                    0 0 5px var(--neon-cyan),
                    0 0 10px var(--neon-cyan),
                    0 0 15px var(--neon-cyan);
            }
            to {
                text-shadow: 
                    0 0 10px var(--neon-cyan),
                    0 0 20px var(--neon-cyan),
                    0 0 30px var(--neon-cyan),
                    0 0 40px var(--neon-cyan);
            }
        }

        /* CART ICON NEÓN */
        #icono-carrito {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: transparent;
            border: 3px solid var(--neon-cyan);
            border-radius: 50%;
            color: var(--neon-cyan);
            font-size: 1.5rem;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 
                0 0 20px rgba(0, 255, 247, 0.3),
                inset 0 0 20px rgba(0, 255, 247, 0.1);
        }

        #icono-carrito:hover {
            background: var(--neon-cyan);
            color: var(--dark-bg);
            box-shadow: 
                0 0 30px var(--neon-cyan),
                0 0 50px var(--neon-cyan);
            transform: translateY(-3px);
        }

        #contador-carrito {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--neon-magenta);
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 0.8rem;
            font-weight: 700;
            min-width: 24px;
            height: 24px;
            display: none;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
            box-shadow: 0 0 20px var(--neon-magenta);
            border: 2px solid var(--dark-bg);
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* PRODUCTS GRID */
        .contenedor {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            padding: 80px 30px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        /* PRODUCT CARD NEÓN */
        .producto {
            background: var(--dark-card);
            border: 2px solid var(--neon-cyan);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 255, 247, 0.2);
            transition: var(--transition);
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .producto::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green));
            transition: left 0.5s;
        }

        .producto:hover::before {
            left: 100%;
        }

        .producto:hover {
            transform: translateY(-10px);
            box-shadow: 
                0 0 30px rgba(0, 255, 247, 0.4),
                0 0 50px rgba(0, 255, 247, 0.2);
            border-color: var(--neon-magenta);
        }

        /* IMAGE CONTAINER */
        .image-container {
            position: relative;
            overflow: hidden;
            height: 280px;
            background: rgba(0, 255, 247, 0.05);
        }

        .producto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
            filter: brightness(0.9);
        }

        .producto:hover img {
            transform: scale(1.1);
            filter: brightness(1.1);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 255, 247, 0.8), rgba(255, 0, 255, 0.8));
            opacity: 0;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .producto:hover .image-overlay {
            opacity: 1;
        }

        .quick-view {
            background: var(--dark-bg);
            border: 2px solid var(--neon-cyan);
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            color: var(--neon-cyan);
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Rajdhani', sans-serif;
            box-shadow: 0 0 20px rgba(0, 255, 247, 0.3);
        }

        .quick-view:hover {
            background: var(--neon-cyan);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-cyan);
            transform: scale(1.05);
        }

        /* PRODUCT INFO */
        .producto .info {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .producto h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--neon-cyan);
            margin-bottom: 10px;
            line-height: 1.3;
            text-shadow: 0 0 10px rgba(0, 255, 247, 0.5);
            letter-spacing: 1px;
        }

        .producto .precio {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--neon-magenta);
            margin-bottom: 20px;
            text-shadow: 0 0 15px var(--neon-magenta);
            letter-spacing: 2px;
        }

        /* BUTTONS SECTION */
        .producto .botones {
            display: flex;
            gap: 12px;
            padding: 0 25px 25px;
        }

        .producto button {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            font-family: 'Rajdhani', sans-serif;
            background: transparent;
        }

        .producto button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.5s;
            z-index: -1;
        }

        .producto button:hover::before {
            left: 0;
        }

        .btn-agregar {
            border-color: var(--neon-cyan);
            color: var(--neon-cyan);
            box-shadow: 0 0 15px rgba(0, 255, 247, 0.3);
        }

        .btn-agregar::before {
            background: var(--neon-cyan);
        }

        .btn-agregar:hover {
            color: var(--dark-bg);
            box-shadow: 
                0 0 25px var(--neon-cyan),
                0 0 40px var(--neon-cyan);
            transform: translateY(-3px);
        }

        .btn-comprar {
            border-color: var(--neon-magenta);
            color: var(--neon-magenta);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.3);
        }

        .btn-comprar::before {
            background: var(--neon-magenta);
        }

        .btn-comprar:hover {
            color: var(--dark-bg);
            box-shadow: 
                0 0 25px var(--neon-magenta),
                0 0 40px var(--neon-magenta);
            transform: translateY(-3px);
        }

        /* BACK BUTTON */
        .volver {
            text-align: center;
            margin: 60px 0;
            position: relative;
            z-index: 10;
            padding-bottom: 80px;
        }

        .volver a {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--neon-cyan);
            background: transparent;
            border: 3px solid var(--neon-cyan);
            padding: 18px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Rajdhani', sans-serif;
            box-shadow: 
                0 0 20px rgba(0, 255, 247, 0.3),
                inset 0 0 20px rgba(0, 255, 247, 0.1);
            position: relative;
            overflow: hidden;
        }

        .volver a::before {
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

        .volver a:hover::before {
            left: 0;
        }

        .volver a:hover {
            color: var(--dark-bg);
            box-shadow: 
                0 0 30px var(--neon-cyan),
                0 0 50px var(--neon-cyan);
            transform: translateY(-5px);
        }

        /* NOTIFICATION */
        #notificacion {
            display: none;
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark-card);
            border: 2px solid var(--neon-cyan);
            color: var(--neon-cyan);
            padding: 20px 40px;
            border-radius: 50px;
            z-index: 2000;
            box-shadow: 
                0 0 30px rgba(0, 255, 247, 0.5),
                inset 0 0 20px rgba(0, 255, 247, 0.1);
            font-weight: 600;
            font-size: 1rem;
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateX(-50%) translateY(100px);
                opacity: 0;
            }
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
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
            z-index: 9999;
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

        /* FADE IN ANIMATION */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* STAGGER ANIMATION */
        .producto:nth-child(1) { animation-delay: 0.1s; }
        .producto:nth-child(2) { animation-delay: 0.2s; }
        .producto:nth-child(3) { animation-delay: 0.3s; }
        .producto:nth-child(4) { animation-delay: 0.4s; }
        .producto:nth-child(5) { animation-delay: 0.5s; }
        .producto:nth-child(6) { animation-delay: 0.6s; }
        .producto:nth-child(7) { animation-delay: 0.7s; }
        .producto:nth-child(8) { animation-delay: 0.8s; }
        .producto:nth-child(9) { animation-delay: 0.9s; }
        .producto:nth-child(10) { animation-delay: 1s; }
        .producto:nth-child(11) { animation-delay: 1.1s; }
        .producto:nth-child(12) { animation-delay: 1.2s; }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .contenedor {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 30px;
                padding: 60px 20px;
            }

            header h1 {
                font-size: 1.5rem;
            }

            .header-content {
                padding: 15px 20px;
            }

            .producto .botones {
                flex-direction: column;
            }

            .producto button {
                padding: 12px 18px;
                font-size: 0.9rem;
            }

            .volver a {
                padding: 15px 30px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .contenedor {
                grid-template-columns: 1fr;
                padding: 40px 15px;
            }

            header h1 {
                font-size: 1.3rem;
            }

            .producto .info {
                padding: 20px;
            }

            .producto .botones {
                padding: 0 20px 20px;
            }

            #icono-carrito {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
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

    <!-- HEADER -->
    <header>
        <div class="header-content">
            <h1><i class="fas fa-bolt me-2"></i>CATÁLOGO GLOW RIDERS</h1>
            <a href="index.php?route=carrito" id="icono-carrito">
                <i class="fas fa-shopping-cart"></i>
                <span id="contador-carrito">0</span>
            </a>
        </div>
    </header>

    <!-- PRODUCTS GRID -->
    <div class="contenedor" id="catalogo-productos">
    <?php
    $idCounter = 1;
    foreach ($productos as $producto) {
        echo '<div class="producto fade-in">';
        echo '  <div class="image-container">';
        echo '      <img src="' . htmlspecialchars($producto['imagen']) . '" alt="' . htmlspecialchars($producto['nombre']) . '">';
        echo '      <div class="image-overlay">';
        echo '          <button class="quick-view"><i class="fas fa-eye me-2"></i>Vista Rápida</button>';
        echo '      </div>';
        echo '  </div>';
        echo '  <div class="info">';
        echo '      <h3>' . htmlspecialchars($producto['nombre']) . '</h3>';
        echo '      <div class="precio">$' . number_format($producto['precio'], 0, ',', '.') . '</div>';
        echo '  </div>';
        echo '  <div class="botones">';

        // BOTÓN DE AGREGAR
        echo '      <button class="btn-agregar" 
                        data-id="' . $idCounter . '" 
                        data-nombre="' . htmlspecialchars($producto['nombre']) . '" 
                        data-precio="' . $producto['precio'] . '"
                        data-imagen="' . htmlspecialchars($producto['imagen']) . '">
                        <i class="fas fa-cart-plus me-2"></i>Agregar
                    </button>';
        
        // BOTÓN DE COMPRAR
        echo '      <button class="btn-comprar" 
                        data-id="' . $idCounter . '" 
                        data-nombre="' . htmlspecialchars($producto['nombre']) . '" 
                        data-precio="' . $producto['precio'] . '"
                        data-imagen="' . htmlspecialchars($producto['imagen']) . '">
                        <i class="fas fa-bolt me-2"></i>Comprar
                    </button>';

        echo '  </div>';
        echo '</div>';
        $idCounter++;
    }
    ?>
    </div>
    
    <!-- NOTIFICATION -->
    <div id="notificacion">
        <i class="fas fa-check-circle me-2"></i>
        Producto añadido al carrito
    </div>

    <!-- BACK BUTTON -->
    <div class="volver">
        <a href="index.html">
            <i class="fas fa-arrow-left"></i>
            Volver al inicio
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- CUSTOM SCRIPTS -->
    <script>
        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Hide loading overlay
            setTimeout(() => {
                document.getElementById('loadingOverlay').style.display = 'none';
            }, 500);

            // Initialize cart counter from localStorage
            updateCartCounter();
            
            // Add event listeners to buttons
            initializeButtons();
            
            // Initialize parallax effect
            initializeParallax();
        });

        // Cart functionality
        function updateCartCounter() {
            const cart = JSON.parse(localStorage.getItem('carrito') || '[]');
            const counter = document.getElementById('contador-carrito');
            const totalItems = cart.reduce((total, item) => total + (item.cantidad || 1), 0);
            
            if (totalItems > 0) {
                counter.textContent = totalItems;
                counter.style.display = 'flex';
            } else {
                counter.style.display = 'none';
            }
        }

        function addToCart(id, nombre, precio) {
            let cart = JSON.parse(localStorage.getItem('carrito') || '[]');
            
            // Check if product already exists
            const existingProduct = cart.find(item => item.id === id);
            
            if (existingProduct) {
                existingProduct.cantidad = (existingProduct.cantidad || 1) + 1;
            } else {
                cart.push({
                    id: id,
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1
                });
            }
            
            localStorage.setItem('carrito', JSON.stringify(cart));
            updateCartCounter();
            showNotification();
        }

        function buyNow(id, nombre, precio) {
            addToCart(id, nombre, precio);
            // Simulate redirect to cart
            setTimeout(() => {
                window.location.href = 'index.php?route=carrito';
            }, 1000);
        }

        function showNotification() {
            const notification = document.getElementById('notificacion');
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        function initializeButtons() {
            // Add to cart buttons
            document.querySelectorAll('.btn-agregar').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const nombre = this.dataset.nombre;
                    const precio = parseInt(this.dataset.precio);
                    
                    // Add loading effect
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Agregando...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        addToCart(id, nombre, precio);
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 500);
                });
            });

            // Buy now buttons
            document.querySelectorAll('.btn-comprar').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const nombre = this.dataset.nombre;
                    const precio = parseInt(this.dataset.precio);
                    
                    // Add loading effect
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Comprando...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        buyNow(id, nombre, precio);
                    }, 500);
                });
            });

            // Quick view buttons
            document.querySelectorAll('.quick-view').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    console.log('Quick view clicked');
                });
            });
        }

        function initializeParallax() {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                
                document.querySelectorAll('.floating-element').forEach((element, index) => {
                    const speed = 0.3 + (index * 0.1);
                    element.style.transform = `translateY(${scrolled * speed}px)`;
                });
            });
        }

        // Smooth scroll for back button
        document.querySelector('.volver a').addEventListener('click', function(e) {
            e.preventDefault();
            
            // Show loading overlay
            document.getElementById('loadingOverlay').style.display = 'flex';
            
            // Redirect after animation
            setTimeout(() => {
                window.location.href = this.href;
            }, 800);
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(10, 10, 10, 0.98)';
                header.style.boxShadow = '0 0 40px rgba(0, 255, 247, 0.5)';
            } else {
                header.style.background = 'rgba(10, 10, 10, 0.95)';
                header.style.boxShadow = '0 0 30px rgba(0, 255, 247, 0.3)';
            }
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all product cards
        document.querySelectorAll('.producto').forEach(card => {
            observer.observe(card);
        });

        // Add hover sound effect (optional)
        document.querySelectorAll('.producto button').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Close any open modals or overlays
                document.querySelectorAll('.modal, .overlay').forEach(element => {
                    element.style.display = 'none';
                });
            }
        });

        // Performance optimization: Lazy loading for images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Add to cart animation effect
        function animateAddToCart(button) {
            const cart = document.getElementById('icono-carrito');
            const buttonRect = button.getBoundingClientRect();
            const cartRect = cart.getBoundingClientRect();
            
            // Create flying element
            const flyingElement = document.createElement('div');
            flyingElement.innerHTML = '<i class="fas fa-shopping-cart"></i>';
            flyingElement.style.cssText = `
                position: fixed;
                left: ${buttonRect.left}px;
                top: ${buttonRect.top}px;
                z-index: 9999;
                color: var(--neon-cyan);
                font-size: 1.5rem;
                pointer-events: none;
                transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            `;
            
            document.body.appendChild(flyingElement);
            
            // Animate to cart
            setTimeout(() => {
                flyingElement.style.left = cartRect.left + 'px';
                flyingElement.style.top = cartRect.top + 'px';
                flyingElement.style.transform = 'scale(0)';
                flyingElement.style.opacity = '0';
            }, 100);
            
            // Remove element after animation
            setTimeout(() => {
                document.body.removeChild(flyingElement);
            }, 900);
        }
    </script>

    <!-- Include original Carrito.js if needed -->
    <script src="../public/js/Carrito.js"></script>
</body>
</html>