<?php
// Espacio para lógica de servidor en el futuro
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Carrito de Compras | Glow Riders</title>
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
        }

        body {
            margin: 0;
            font-family: 'Rajdhani', sans-serif;
            background: var(--dark-bg);
            color: #fff;
            min-height: 100vh;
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

        .cart-container {
            max-width: 1000px;
            margin: 50px auto;
            background: rgba(20, 20, 20, 0.95);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 
                0 0 40px rgba(0, 255, 247, 0.3),
                inset 0 0 40px rgba(0, 255, 247, 0.05);
            border: 2px solid var(--neon-cyan);
            position: relative;
            z-index: 1;
        }

        .cart-container::before {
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

        h2 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
            color: var(--neon-cyan);
            font-weight: 900;
            letter-spacing: 3px;
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan),
                0 0 30px var(--neon-cyan);
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0, 255, 247, 0.2);
            padding: 25px 0;
            transition: var(--transition);
        }

        .cart-item:hover {
            background: rgba(0, 255, 247, 0.05);
            padding-left: 15px;
            padding-right: 15px;
            border-radius: 10px;
        }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--neon-magenta);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.3);
        }

        .item-info {
            flex: 2;
            margin-left: 25px;
        }

        .item-info h4 {
            margin: 0;
            font-size: 1.3rem;
            color: var(--neon-cyan);
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 10px var(--neon-cyan);
            letter-spacing: 1px;
        }

        .item-info p {
            margin: 8px 0;
            color: #999;
            font-size: 1rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .quantity-controls button {
            width: 35px;
            height: 35px;
            background: transparent;
            border: 2px solid var(--neon-magenta);
            color: var(--neon-magenta);
            border-radius: 50%;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .quantity-controls button:hover {
            background: var(--neon-magenta);
            color: var(--dark-bg);
            box-shadow: 0 0 15px var(--neon-magenta);
            transform: scale(1.1);
        }

        .quantity-controls span {
            margin: 0 10px;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--neon-cyan);
            min-width: 30px;
            text-align: center;
        }

        .price {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            min-width: 120px;
            text-align: right;
            color: var(--neon-magenta);
            text-shadow: 0 0 10px var(--neon-magenta);
            letter-spacing: 1px;
        }

        .remove-btn {
            background: transparent;
            border: 2px solid #dc3545;
            color: #dc3545;
            font-size: 20px;
            cursor: pointer;
            margin-left: 20px;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .remove-btn:hover {
            background: #dc3545;
            color: #fff;
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.6);
            transform: scale(1.1);
        }

        .total {
            text-align: right;
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid var(--neon-cyan);
            font-weight: 900;
        }

        .total span {
            color: var(--neon-cyan);
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan);
        }

        .acciones {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Rajdhani', sans-serif;
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.4s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 0;
        }

        .btn-pagar {
            background: transparent;
            border: 3px solid var(--neon-green);
            color: var(--neon-green);
        }

        .btn-pagar::before {
            background: var(--neon-green);
        }

        .btn-pagar:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 25px rgba(57, 255, 20, 0.6);
            transform: translateY(-2px);
        }

        .btn-seguir {
            background: transparent;
            border: 3px solid var(--neon-cyan);
            color: var(--neon-cyan);
        }

        .btn-seguir::before {
            background: var(--neon-cyan);
        }

        .btn-seguir:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 25px rgba(0, 255, 247, 0.6);
            transform: translateY(-2px);
        }

        #cart-empty-message {
            text-align: center;
            padding: 60px 20px;
        }

        #cart-empty-message p {
            font-size: 1.5rem;
            color: #999;
            font-family: 'Orbitron', sans-serif;
        }

        #cart-empty-message i {
            font-size: 5rem;
            color: var(--neon-cyan);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        /* FLOATING ELEMENTS */
        .floating-element {
            position: fixed;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 5%;
            background: var(--neon-cyan);
            animation: float1 8s ease-in-out infinite;
        }

        .floating-element:nth-child(2) {
            bottom: 10%;
            right: 5%;
            background: var(--neon-magenta);
            animation: float2 10s ease-in-out infinite;
        }

        @keyframes float1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.2); }
        }

        @keyframes float2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-30px, 30px) scale(1.2); }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .cart-container {
                margin: 20px;
                padding: 25px;
            }

            h2 {
                font-size: 2rem;
            }

            .cart-item {
                flex-wrap: wrap;
                gap: 15px;
            }

            .cart-item img {
                width: 80px;
                height: 80px;
            }

            .item-info {
                flex: 1 1 100%;
                margin-left: 0;
                order: 2;
            }

            .quantity-controls {
                order: 3;
            }

            .price {
                order: 4;
                text-align: left;
            }

            .remove-btn {
                order: 1;
                margin-left: auto;
            }

            .acciones {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- FLOATING ELEMENTS -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <div class="cart-container">
        <h2><i class="fas fa-shopping-cart"></i> TU CARRITO</h2>

        <div id="cart-items-container"></div>
        
        <div id="cart-empty-message" style="display: none;">
            <i class="fas fa-shopping-cart"></i>
            <p>Tu carrito está vacío.</p>
        </div>

        <div class="total">
            Total: <span id="total-price">$0</span>
        </div>
        
        <div class="acciones">
            <a href="../Pages/productx.php" class="btn btn-seguir">
                <i class="fas fa-arrow-left"></i> Seguir comprando
            </a>
            <a href="../Pages/ofertas.php" class="btn btn-seguir">
                <i class="fas fa-fire"></i> Ver Ofertas
            </a>
            <a href="index.php?route=pago" id="btn-pagar" class="btn btn-pagar">
                <i class="fas fa-credit-card"></i> Proceder al pago
            </a>
        </div>
    </div>

   <script>
    const cartItemsContainer = document.getElementById('cart-items-container');
    const totalPriceElement = document.getElementById('total-price');
    const emptyCartMessage = document.getElementById('cart-empty-message');
    const checkoutButton = document.getElementById('btn-pagar');
    
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    // --- NEW: Function to communicate with the database ---
    async function sincronizarCarritoConDB() {
        try {
            await fetch('../services/actualizar_carrito_db.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ carrito: carrito }),
            });
            console.log("Cart synchronized with the database.");
        } catch (error) {
            console.error('Error synchronizing:', error);
        }
    }

    // --- KEY FUNCTION to save changes locally AND to the database ---
    function saveCartAndReload() {
        // Save to the browser's memory
        localStorage.setItem('carrito', JSON.stringify(carrito));
        const total = carrito.reduce((sum, producto) => sum + (producto.precio * producto.cantidad), 0);
        localStorage.setItem('totalCompra', total);
        
        // Notify the database of the changes
        sincronizarCarritoConDB();
        
        // Update the view
        renderCart();
    }

    function renderCart() {
        cartItemsContainer.innerHTML = ''; 

        if (carrito.length === 0) {
            emptyCartMessage.style.display = 'block';
            checkoutButton.style.display = 'none';
            totalPriceElement.parentElement.style.display = 'none';
        } else {
            emptyCartMessage.style.display = 'none';
            checkoutButton.style.display = 'block';
            totalPriceElement.parentElement.style.display = 'block';

            carrito.forEach(producto => {
                const itemHTML = `
                    <div class="cart-item" data-id="${producto.id}">
                        <img src="${producto.imagen}" alt="${producto.nombre}">
                        <div class="item-info">
                            <h4>${producto.nombre}</h4>
                        </div>
                        <div class="quantity-controls">
                            <button onclick="decreaseQuantity('${producto.id}')"><i class="fas fa-minus"></i></button>
                            <span>${producto.cantidad}</span>
                            <button onclick="increaseQuantity('${producto.id}')"><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="price">$${(producto.precio * producto.cantidad).toLocaleString('es-CO')}</div>
                        <button class="remove-btn" onclick="removeItem('${producto.id}')"><i class="fas fa-trash"></i></button>
                    </div>
                `;
                cartItemsContainer.innerHTML += itemHTML;
            });
        }
        updateTotal();
    }

    function updateTotal() {
        const total = carrito.reduce((sum, producto) => sum + (producto.precio * producto.cantidad), 0);
        totalPriceElement.textContent = `$${total.toLocaleString("es-CO")}`;
    }

    // --- CORRECTED INTERACTIVE FUNCTIONS ---
    // We attach them to the 'window' object to make them globally accessible
    window.increaseQuantity = function(productId) {
        const producto = carrito.find(p => p.id === productId);
        if (producto) {
            producto.cantidad++;
            saveCartAndReload();
        }
    }

    window.decreaseQuantity = function(productId) {
        const producto = carrito.find(p => p.id === productId);
        if (producto && producto.cantidad > 1) {
            producto.cantidad--;
        } else if (producto) {
            carrito = carrito.filter(p => p.id !== productId);
        }
        saveCartAndReload();
    }

    window.removeItem = function(productId) {
        carrito = carrito.filter(p => p.id !== productId);
        saveCartAndReload();
    }

    // Initial cart load
    renderCart();
</script>
</body>
</html>