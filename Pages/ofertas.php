<?php
// 1. Conexión a la base de datos
include __DIR__ . '/../config/conexion.php'; // Usar conexión central

// 2. Consulta para obtener solo los productos marcados como 'en_oferta = 1'
$query = "SELECT * FROM productos WHERE en_oferta = 1";
$result = $conn->query($query);

// 3. Guardar los productos en un array para usarlos en el HTML
$productos_en_oferta = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $productos_en_oferta[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas | Glow Riders</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --neon-cyan: #00fff7;
            --neon-magenta: #ff00ff;
            --neon-yellow: #ffff00;
            --neon-green: #39ff14;
            --neon-orange: #ff6600;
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
            font-family: 'Rajdhani', sans-serif;
            background: var(--dark-bg);
            color: #fff;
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
                linear-gradient(90deg, rgba(255, 0, 255, 0.03) 1px, transparent 1px),
                linear-gradient(rgba(255, 0, 255, 0.03) 1px, transparent 1px);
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

        /* HEADER */
        header {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 3px solid var(--neon-orange);
            color: white;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 0 40px rgba(255, 102, 0, 0.4);
            position: relative;
            z-index: 100;
        }

        header::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: -100%;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--neon-orange), var(--neon-yellow), transparent);
            animation: headerBorder 3s linear infinite;
        }

        @keyframes headerBorder {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        header h1 {
            font-family: 'Orbitron', sans-serif;
            margin: 0;
            font-size: 3rem;
            font-weight: 900;
            color: var(--neon-orange);
            text-shadow: 
                0 0 10px var(--neon-orange),
                0 0 20px var(--neon-orange),
                0 0 30px var(--neon-orange),
                0 0 40px var(--neon-orange);
            letter-spacing: 4px;
            animation: glowPulse 2s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
                text-shadow: 
                    0 0 10px var(--neon-orange),
                    0 0 20px var(--neon-orange),
                    0 0 30px var(--neon-orange);
            }
            50% {
                text-shadow: 
                    0 0 20px var(--neon-orange),
                    0 0 30px var(--neon-orange),
                    0 0 40px var(--neon-orange),
                    0 0 50px var(--neon-orange);
            }
        }

        header p {
            margin-top: 1rem;
            font-size: 1.3rem;
            color: var(--neon-yellow);
            font-weight: 600;
            letter-spacing: 2px;
            text-shadow: 0 0 10px var(--neon-yellow);
        }

        #icono-carrito {
            position: absolute;
            top: 2rem;
            right: 2rem;
            cursor: pointer;
            color: var(--neon-cyan);
            text-decoration: none;
            font-size: 2rem;
            transition: var(--transition);
            text-shadow: 0 0 10px var(--neon-cyan);
        }

        #icono-carrito:hover {
            transform: scale(1.1);
            text-shadow: 
                0 0 20px var(--neon-cyan),
                0 0 30px var(--neon-cyan);
        }

        #contador-carrito {
            position: absolute;
            top: -10px;
            right: -10px;
            background: var(--neon-magenta);
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 14px;
            font-weight: bold;
            display: none;
            box-shadow: 0 0 15px var(--neon-magenta);
            animation: cartPulse 1s ease-in-out infinite;
        }

        @keyframes cartPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* CONTENEDOR DE PRODUCTOS */
        .contenedor {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            padding: 3rem;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* TARJETA DE PRODUCTO */
        .producto {
            display: flex;
            flex-direction: column;
            background: rgba(20, 20, 20, 0.95);
            border: 2px solid var(--neon-orange);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 
                0 0 30px rgba(255, 102, 0, 0.3),
                inset 0 0 30px rgba(255, 102, 0, 0.05);
            text-align: center;
            transition: var(--transition);
            position: relative;
        }

        .producto::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-orange), var(--neon-yellow), transparent);
            transition: left 0.5s;
        }

        .producto:hover::before {
            left: 100%;
        }

        .producto:hover {
            transform: translateY(-10px);
            box-shadow: 
                0 0 50px rgba(255, 102, 0, 0.5),
                inset 0 0 50px rgba(255, 102, 0, 0.08);
            border-color: var(--neon-yellow);
        }

        .producto img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            filter: brightness(0.9);
            transition: var(--transition);
        }

        .producto:hover img {
            filter: brightness(1.1);
            transform: scale(1.05);
        }

        .producto .info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .producto h3 {
            margin: 0 0 1rem;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
            letter-spacing: 1px;
        }

        /* BADGE DE OFERTA */
        .oferta-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--neon-orange);
            color: var(--dark-bg);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 900;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 0 20px var(--neon-orange);
            animation: badgePulse 1.5s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% {
                box-shadow: 0 0 20px var(--neon-orange);
            }
            50% {
                box-shadow: 0 0 30px var(--neon-orange), 0 0 40px var(--neon-orange);
            }
        }

        /* PRECIOS */
        .precios {
            margin: 1rem 0;
        }

        .precio-antes {
            text-decoration: line-through;
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .precio-ahora {
            display: block;
            margin-top: 0.5rem;
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            color: var(--neon-orange);
            font-size: 2rem;
            text-shadow: 0 0 15px var(--neon-orange);
            letter-spacing: 1px;
        }

        .descuento {
            display: inline-block;
            margin-top: 0.5rem;
            background: rgba(255, 102, 0, 0.2);
            color: var(--neon-yellow);
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 1px solid var(--neon-yellow);
        }

        /* BOTONES */
        .botones {
            display: flex;
            gap: 10px;
            padding: 0 1.5rem 1.5rem;
        }

        button {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Rajdhani', sans-serif;
            position: relative;
            overflow: hidden;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.4s;
            z-index: -1;
        }

        button:hover::before {
            left: 0;
        }

        .btn-agregar {
            background: transparent;
            border: 2px solid var(--neon-magenta);
            color: var(--neon-magenta);
        }

        .btn-agregar::before {
            background: var(--neon-magenta);
        }

        .btn-agregar:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 20px var(--neon-magenta);
            transform: translateY(-2px);
        }

        .btn-comprar {
            background: transparent;
            border: 2px solid var(--neon-cyan);
            color: var(--neon-cyan);
        }

        .btn-comprar::before {
            background: var(--neon-cyan);
        }

        .btn-comprar:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 20px var(--neon-cyan);
            transform: translateY(-2px);
        }

        /* BOTÓN VOLVER */
        .volver {
            text-align: center;
            margin: 3rem 0;
            padding-bottom: 3rem;
            position: relative;
            z-index: 1;
        }

        .volver a {
            text-decoration: none;
            color: var(--neon-cyan);
            background: transparent;
            padding: 15px 35px;
            border: 3px solid var(--neon-cyan);
            border-radius: 10px;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 0 20px rgba(0, 255, 247, 0.3);
            display: inline-block;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            font-family: 'Rajdhani', sans-serif;
        }

        .volver a::before {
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

        .volver a:hover::before {
            left: 0;
        }

        .volver a:hover {
            color: var(--dark-bg);
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.6);
            transform: translateY(-2px);
        }

        /* NOTIFICACIÓN */
        #notificacion {
            display: none;
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(20, 20, 20, 0.95);
            color: var(--neon-green);
            padding: 20px 40px;
            border-radius: 10px;
            z-index: 2000;
            box-shadow: 
                0 0 30px rgba(57, 255, 20, 0.5),
                inset 0 0 20px rgba(57, 255, 20, 0.1);
            border: 2px solid var(--neon-green);
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 1px;
            animation: notifSlide 0.5s ease;
        }

        @keyframes notifSlide {
            from {
                bottom: -100px;
                opacity: 0;
            }
            to {
                bottom: 30px;
                opacity: 1;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2rem;
            }

            header p {
                font-size: 1rem;
            }

            #icono-carrito {
                top: 1rem;
                right: 1rem;
                font-size: 1.5rem;
            }

            .contenedor {
                grid-template-columns: 1fr;
                padding: 2rem 1rem;
            }

            .producto h3 {
                font-size: 1.2rem;
            }

            .precio-ahora {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- ================================================================
         ENCABEZADO DE LA PÁGINA DE OFERTAS
         Incluye:
         - Título animado con íconos
         - Subtítulo invitando a aprovechar descuentos
         - Ícono del carrito con contador dinámico
    ================================================================= -->
    <header>
        <h1><i class="fas fa-fire"></i> OFERTAS EXCLUSIVAS <i class="fas fa-fire"></i></h1>
        <p>Aprovecha nuestros descuentos por tiempo limitado</p>

        <!-- Enlace al carrito de compras (usa el parámetro route del router MVC) -->
        <a href="index.php?route=carrito" id="icono-carrito">
            <i class="fas fa-shopping-cart"></i>
            
            <!-- Contador dinámico del carrito (lo actualiza Carrito.js) -->
            <span id="contador-carrito">0</span>
        </a>
    </header>

    <!-- ================================================================
         CONTENEDOR PRINCIPAL DEL CATÁLOGO DE PRODUCTOS EN OFERTA
         Aquí se listan productos usando un bucle PHP foreach
    ================================================================= -->
    <div class="contenedor" id="catalogo-productos">

        <!-- Bucle PHP: recorre todos los productos en oferta -->
        <?php foreach ($productos_en_oferta as $producto): ?>

            <?php
                // -------------------------------------------------------------------
                // CALCULA EL PORCENTAJE DE DESCUENTO
                // Fórmula: (precio_original - precio_oferta) / precio_original * 100
                // round() redondea al número entero más cercano
                // -------------------------------------------------------------------
                $descuento = round((($producto['precio'] - $producto['precio_oferta']) / $producto['precio']) * 100);
            ?>

            <!-- TARJETA INDIVIDUAL DEL PRODUCTO -->
            <div class="producto">

                <!-- Etiqueta que muestra el porcentaje de descuento -->
                <span class="oferta-badge">
                    <i class="fas fa-bolt"></i> -<?php echo $descuento; ?>%
                </span>

                <!-- Imagen del producto -->
                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>"
                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>">

                <!-- Sección de información del producto -->
                <div class="info">
                    <div>
                        <!-- Nombre del producto -->
                        <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>

                        <!-- Sección con precios -->
                        <div class="precios">
                            
                            <!-- Precio antes del descuento -->
                            <span class="precio-antes">
                                Antes: $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
                            </span>

                            <!-- Precio actual en oferta -->
                            <span class="precio-ahora">
                                $<?php echo number_format($producto['precio_oferta'], 0, ',', '.'); ?>
                            </span>

                            <!-- Ahorro total del cliente -->
                            <span class="descuento">
                                ¡Ahorra $<?php echo number_format($producto['precio'] - $producto['precio_oferta'], 0, ',', '.'); ?>!
                            </span>
                        </div>
                    </div>

                    <!-- BOTONES DEL PRODUCTO -->
                    <div class="botones">

                        <!-- ----------------------------------------------------
                             BOTÓN “Agregar al carrito”
                             Usa atributos data- para que Carrito.js pueda leer:
                                 - data-id
                                 - data-nombre
                                 - data-precio
                        ----------------------------------------------------- -->
                        <button class="btn-agregar"
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                data-precio="<?php echo $producto['precio_oferta']; ?>">
                            <i class="fas fa-cart-plus"></i> Agregar
                        </button>

                        <!-- ----------------------------------------------------
                             BOTÓN “Comprar”
                             Usa los mismos atributos, pero ejecuta una acción
                             diferente en Carrito.js (compra rápida)
                        ----------------------------------------------------- -->
                        <button class="btn-comprar"
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                data-precio="<?php echo $producto['precio_oferta']; ?>">
                            <i class="fas fa-bolt"></i> Comprar
                        </button>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    </div>

    <!-- ================================================================
         NOTIFICACIÓN ANIMADA QUE SE MUESTRA CUANDO SE AGREGA UN PRODUCTO
         Carrito.js controla su aparición/desaparición
    ================================================================= -->
    <div id="notificacion">
        <i class="fas fa-check-circle"></i> Producto añadido al carrito
    </div>

    <!-- Botón para regresar a la página principal -->
    <div class="volver">
        <a href="index.html"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
    </div>

    <!-- ================================================================
         ARCHIVO JAVASCRIPT RESPONSABLE DEL FUNCIONAMIENTO DEL CARRITO
         Maneja:
         - LocalStorage
         - Contador del carrito
         - Notificaciones
         - Eventos de botones
    ================================================================= -->
    <script src="../public/js/Carrito.js"></script>

</body>
</html>
