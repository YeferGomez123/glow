<?php
// ========================================================================
// 1. CONEXIÓN A LA BASE DE DATOS
// ========================================================================

// Se incluye el archivo que contiene la conexión a la base de datos.
// IMPORTANTE: esto TAMPOCO usa POO, es simplemente un include que expone $conn.
include __DIR__ . '/../config/conexion.php';


// ========================================================================
// 2. CONSULTAS PARA OBTENER DATOS DE LAS TARJETAS DE ESTADÍSTICAS
// ========================================================================
// Todas estas operaciones son SQL directas y PROGRAMACIÓN ESTRUCTURADA.
// NO hay clases, NO hay objetos, NO hay instancias → Por lo tanto NO hay POO.
// ========================================================================


// -----------------------------
// Total de Usuarios registrados
// -----------------------------
$queryUsuarios = "SELECT COUNT(id) AS total FROM usuarios";
$resultUsuarios = $conn->query($queryUsuarios);

// fetch_assoc() devuelve un array asociativo con el resultado
// El operador ?? 0 sirve para evitar errores si no existe el índice 'total'
$totalUsuarios = $resultUsuarios->fetch_assoc()['total'] ?? 0;


// -----------------------------
// Total de Productos registrados
// -----------------------------
$queryProductos = "SELECT COUNT(id) AS total FROM productos";
$resultProductos = $conn->query($queryProductos);
$totalProductos = $resultProductos->fetch_assoc()['total'] ?? 0;


// ---------------------------------------
// Total de Pedidos (tabla de pagos)
// ---------------------------------------
$queryPedidos = "SELECT COUNT(id) AS total FROM pagos";
$resultPedidos = $conn->query($queryPedidos);
$totalPedidos = $resultPedidos->fetch_assoc()['total'] ?? 0;


// -------------------------------------------------------
// Total de Productos en Carritos Activos (suma de cantidad)
// -------------------------------------------------------
$queryCarrito = "SELECT SUM(cantidad) AS total FROM carritos";
$resultCarrito = $conn->query($queryCarrito);
$totalCarrito = $resultCarrito->fetch_assoc()['total'] ?? 0;


// -------------------------------------------------------------------
// Ventas Realizadas Hoy (compara la fecha del pago con la fecha actual)
// -------------------------------------------------------------------
$queryVentasHoy = "SELECT COUNT(id) AS total FROM pagos 
                   WHERE DATE(fecha_pago) = CURDATE()";
$resultVentasHoy = $conn->query($queryVentasHoy);
$ventasHoy = $resultVentasHoy->fetch_assoc()['total'] ?? 0;


// ========================================================================
// 3. CONSULTAS PARA OBTENER LISTAS DE ELEMENTOS RECIENTES
// ========================================================================
// Nuevamente, estas consultas solo devuelven arrays → NO HAY POO EN ESTE ARCHIVO.
// ========================================================================


// -----------------------------------------------------------
// Últimos 5 productos agregados (ordenados por ID descendente)
// -----------------------------------------------------------
$queryProductosRecientes = "SELECT nombre, precio, stock 
                            FROM productos 
                            ORDER BY id DESC 
                            LIMIT 5";

$resultProductosRecientes = $conn->query($queryProductosRecientes);

$productosRecientes = []; // Se inicializa un array vacío

// Se recorren los resultados y se guardan en el array
while($row = $resultProductosRecientes->fetch_assoc()) {
    $productosRecientes[] = $row;
}


// -----------------------------------------------------------
// Últimos 5 pedidos (pagos recientes)
// -----------------------------------------------------------
$queryPedidosRecientes = "SELECT id, nombre AS usuario, total 
                          FROM pagos 
                          ORDER BY id DESC 
                          LIMIT 5";

$resultPedidosRecientes = $conn->query($queryPedidosRecientes);

$pedidosRecientes = [];

while($row = $resultPedidosRecientes->fetch_assoc()) {

    // Se agrega manualmente un estado "completed" a cada pedido
    $row['estado'] = 'completed';

    // Se agrega cada registro al array principal
    $pedidosRecientes[] = $row;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Neon - Glow Riders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-cyan: #00fff7;
            --neon-magenta: #ff00ff;
            --neon-yellow: #ffff00;
            --neon-green: #39ff14;
            --neon-orange: #ff6600;
            --neon-pink: #ff10f0;
            --neon-blue: #0ff;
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
            overflow-x: hidden;
            position: relative;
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

        /* FLOATING ELEMENTS */
        .floating-element {
            position: fixed;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            opacity: 0.12;
            animation: floatNeon 12s ease-in-out infinite;
            filter: blur(70px);
            z-index: 1;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            left: 5%;
            background: var(--neon-cyan);
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 50%;
            right: 10%;
            background: var(--neon-magenta);
            animation-delay: 3s;
        }

        .floating-element:nth-child(3) {
            bottom: 15%;
            left: 15%;
            background: var(--neon-green);
            animation-delay: 6s;
        }

        .floating-element:nth-child(4) {
            top: 30%;
            right: 30%;
            background: var(--neon-orange);
            animation-delay: 9s;
        }

        @keyframes floatNeon {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            25% { 
                transform: translate(40px, -40px) scale(1.3);
            }
            50% { 
                transform: translate(-30px, 30px) scale(0.8);
            }
            75% { 
                transform: translate(30px, 40px) scale(1.2);
            }
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 10;
        }

        /* SIDEBAR NEON */
        .sidebar {
            width: 280px;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-right: 3px solid var(--neon-cyan);
            box-shadow: 0 0 40px rgba(0, 255, 247, 0.4);
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 2rem;
            border-bottom: 2px solid rgba(0, 255, 247, 0.3);
            background: linear-gradient(135deg, rgba(0, 255, 247, 0.1) 0%, transparent 100%);
            position: relative;
        }

        .sidebar-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green));
            background-size: 200% 100%;
            animation: borderFlow 3s linear infinite;
        }

        @keyframes borderFlow {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        .sidebar-header h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--neon-cyan);
            font-size: 1.8rem;
            font-weight: 900;
            text-shadow: 
                0 0 10px var(--neon-cyan),
                0 0 20px var(--neon-cyan),
                0 0 40px var(--neon-cyan);
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
        }

        .sidebar-header p {
            color: var(--neon-magenta);
            font-size: 0.9rem;
            font-weight: 600;
            text-shadow: 0 0 10px var(--neon-magenta);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-header i {
            margin-right: 10px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
                filter: brightness(1);
            }
            50% { 
                transform: scale(1.2);
                filter: brightness(1.8);
            }
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 1.2rem 2rem;
            color: #ddd;
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 1px;
            position: relative;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(90deg, var(--neon-cyan), transparent);
            transition: width 0.3s;
        }

        .nav-item:hover::before,
        .nav-item.active::before {
            width: 100%;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(0, 255, 247, 0.1);
            border-left-color: var(--neon-cyan);
            color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
            transform: translateX(10px);
        }

        .nav-item i {
            width: 25px;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        /* DASHBOARD HEADER */
        .dashboard-header {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem 3rem;
            border-radius: 25px;
            border: 3px solid var(--neon-magenta);
            box-shadow: 
                0 0 40px rgba(255, 0, 255, 0.4),
                inset 0 0 30px rgba(255, 0, 255, 0.05);
            margin-bottom: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-magenta), var(--neon-cyan), var(--neon-green));
            background-size: 200% 100%;
            animation: borderFlow 3s linear infinite;
        }

        .dashboard-header h1 {
            font-family: 'Orbitron', sans-serif;
            color: var(--neon-magenta);
            font-size: 3rem;
            font-weight: 900;
            text-shadow: 
                0 0 15px var(--neon-magenta),
                0 0 30px var(--neon-magenta),
                0 0 45px var(--neon-magenta);
            letter-spacing: 4px;
            animation: glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
                text-shadow: 
                    0 0 15px var(--neon-magenta),
                    0 0 30px var(--neon-magenta);
            }
            50% {
                text-shadow: 
                    0 0 25px var(--neon-magenta),
                    0 0 50px var(--neon-magenta),
                    0 0 75px var(--neon-magenta);
            }
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--neon-cyan), var(--neon-magenta));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-bg);
            font-weight: 900;
            font-size: 1.5rem;
            font-family: 'Orbitron', sans-serif;
            box-shadow: 
                0 0 30px rgba(0, 255, 247, 0.6),
                0 0 50px rgba(255, 0, 255, 0.4);
            animation: avatarPulse 3s infinite;
        }

        @keyframes avatarPulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 
                    0 0 30px rgba(0, 255, 247, 0.6),
                    0 0 50px rgba(255, 0, 255, 0.4);
            }
            50% { 
                transform: scale(1.1);
                box-shadow: 
                    0 0 40px rgba(0, 255, 247, 0.8),
                    0 0 70px rgba(255, 0, 255, 0.6);
            }
        }

        .user-info p {
            margin: 0;
            font-weight: 700;
            color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
            font-size: 1.1rem;
        }

        .user-info small {
            color: #999;
            font-size: 0.9rem;
        }

        /* STATS GRID NEON */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 25px;
            border: 3px solid;
            box-shadow: 0 0 30px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-15px) scale(1.05);
        }

        .stat-card:nth-child(1) {
            border-color: var(--neon-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.4);
        }

        .stat-card:nth-child(1):hover {
            box-shadow: 0 0 50px rgba(0, 255, 247, 0.6);
        }

        .stat-card:nth-child(2) {
            border-color: var(--neon-magenta);
            box-shadow: 0 0 30px rgba(255, 0, 255, 0.4);
        }

        .stat-card:nth-child(2):hover {
            box-shadow: 0 0 50px rgba(255, 0, 255, 0.6);
        }

        .stat-card:nth-child(3) {
            border-color: var(--neon-green);
            box-shadow: 0 0 30px rgba(57, 255, 20, 0.4);
        }

        .stat-card:nth-child(3):hover {
            box-shadow: 0 0 50px rgba(57, 255, 20, 0.6);
        }

        .stat-card:nth-child(4) {
            border-color: var(--neon-orange);
            box-shadow: 0 0 30px rgba(255, 102, 0, 0.4);
        }

        .stat-card:nth-child(4):hover {
            box-shadow: 0 0 50px rgba(255, 102, 0, 0.6);
        }

        .stat-card:nth-child(5) {
            border-color: var(--neon-yellow);
            box-shadow: 0 0 30px rgba(255, 255, 0, 0.4);
        }

        .stat-card:nth-child(5):hover {
            box-shadow: 0 0 50px rgba(255, 255, 0, 0.6);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .stat-card:nth-child(1) .stat-icon {
            background: var(--neon-cyan);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-cyan);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: var(--neon-magenta);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-magenta);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: var(--neon-green);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-green);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: var(--neon-orange);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-orange);
        }

        .stat-card:nth-child(5) .stat-icon {
            background: var(--neon-yellow);
            color: var(--dark-bg);
            box-shadow: 0 0 30px var(--neon-yellow);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
        }

        .stat-card:nth-child(1) .stat-number {
            color: var(--neon-cyan);
            text-shadow: 0 0 20px var(--neon-cyan);
        }

        .stat-card:nth-child(2) .stat-number {
            color: var(--neon-magenta);
            text-shadow: 0 0 20px var(--neon-magenta);
        }

        .stat-card:nth-child(3) .stat-number {
            color: var(--neon-green);
            text-shadow: 0 0 20px var(--neon-green);
        }

        .stat-card:nth-child(4) .stat-number {
            color: var(--neon-orange);
            text-shadow: 0 0 20px var(--neon-orange);
        }

        .stat-card:nth-child(5) .stat-number {
            color: var(--neon-yellow);
            text-shadow: 0 0 20px var(--neon-yellow);
        }

        .stat-label {
            color: #ccc;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .content-card {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            border: 3px solid;
            overflow: hidden;
            box-shadow: 0 0 30px;
            transition: var(--transition);
            position: relative;
        }

        .content-card:nth-child(1) {
            border-color: var(--neon-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 247, 0.3);
        }

        .content-card:nth-child(2) {
            border-color: var(--neon-magenta);
            box-shadow: 0 0 30px rgba(255, 0, 255, 0.3);
        }

        .content-card:hover {
            transform: translateY(-10px);
        }

        .content-card:nth-child(1):hover {
            box-shadow: 0 0 50px rgba(0, 255, 247, 0.5);
        }

        .content-card:nth-child(2):hover {
            box-shadow: 0 0 50px rgba(255, 0, 255, 0.5);
        }

        .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green));
            background-size: 200% 100%;
            animation: borderFlow 3s linear infinite;
        }

        .content-card-header {
            padding: 2rem;
            border-bottom: 2px solid rgba(0, 255, 247, 0.2);
            background: rgba(0, 255, 247, 0.05);
        }

        .content-card:nth-child(2) .content-card-header {
            background: rgba(255, 0, 255, 0.05);
            border-bottom-color: rgba(255, 0, 255, 0.2);
        }

        .content-card-header h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .content-card:nth-child(1) .content-card-header h3 {
            color: var(--neon-cyan);
            text-shadow: 0 0 15px var(--neon-cyan);
        }

        .content-card:nth-child(2) .content-card-header h3 {
            color: var(--neon-magenta);
            text-shadow: 0 0 15px var(--neon-magenta);
        }

        .content-card-header i {
            font-size: 1.8rem;
        }

        .content-card-body {
            padding: 2rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .content-card-body::-webkit-scrollbar {
            width: 8px;
        }

        .content-card-body::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .content-card-body::-webkit-scrollbar-thumb {
            background: var(--neon-cyan);
            border-radius: 10px;
            box-shadow: 0 0 10px var(--neon-cyan);
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: var(--transition);
            border-radius: 15px;
            margin-bottom: 10px;
        }

        .list-item:hover {
            background: rgba(0, 255, 247, 0.05);
            border-color: var(--neon-cyan);
            transform: translateX(10px);
        }

        .content-card:nth-child(2) .list-item:hover {
            background: rgba(255, 0, 255, 0.05);
            border-color: var(--neon-magenta);
        }

        .item-info h4 {
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .item-info p {
            color: #999;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .item-value {
            font-weight: 900;
            font-size: 1.3rem;
            font-family: 'Orbitron', sans-serif;
        }

        .content-card:nth-child(1) .item-value {
            color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
        }

        .content-card:nth-child(2) .item-value {
            color: var(--neon-magenta);
            text-shadow: 0 0 10px var(--neon-magenta);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
            display: inline-block;
        }

        .status-completed { 
            background: rgba(57, 255, 20, 0.2);
            color: var(--neon-green);
            border: 2px solid var(--neon-green);
            box-shadow: 0 0 15px rgba(57, 255, 20, 0.3);
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .dashboard-header {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
                padding: 1.5rem;
            }

            .dashboard-header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        /* FADE IN ANIMATIONS */
        .fade-in {
            opacity: 0;
            transform: translateY(50px);
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-delay-1 { animation-delay: 0.1s; }
        .fade-in-delay-2 { animation-delay: 0.2s; }
        .fade-in-delay-3 { animation-delay: 0.3s; }
        .fade-in-delay-4 { animation-delay: 0.4s; }
        .fade-in-delay-5 { animation-delay: 0.5s; }
        .fade-in-delay-6 { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- ELEMENTOS FLOTANTES DEL FONDO
         Estos divs crean burbujas o figuras que se mueven con el efecto parallax -->
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <div class="dashboard-container">
        <!-- BARRA LATERAL (SIDEBAR) DEL PANEL -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <!-- TÍTULO DEL PANEL -->
                <h2><i class="fas fa-gem"></i> GLOW RIDERS</h2>
                <p>Panel de Administración</p>
            </div>

            <!-- MENÚ DE NAVEGACIÓN LATERAL -->
            <nav class="sidebar-nav">
                <!-- Enlace activo marcado con .active -->
                <a href="#" class="nav-item active">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>

                <!-- Enlaces que llevan a otras páginas -->
                <a href="productos.php" class="nav-item">
                    <i class="fas fa-box"></i> Ofertas
                </a>

                <a href="Actualizar_Catalogo.php" class="nav-item">
                    <i class="fas fa-box"></i> Productos
                </a>

                <a href="pedidos.php" class="nav-item">
                    <i class="fas fa-shopping-cart"></i> Pedidos
                </a>

                <a href="/glow/Pages/usuarios.php" class="nav-item">
                    <i class="fas fa-users"></i> Usuarios
                </a>

                <a href="index.html" class="nav-item">
                    <i class="fas fa-chart-bar"></i> Inicio
                </a>
            </nav>
        </aside>

        <!-- CONTENIDO PRINCIPAL DEL DASHBOARD -->
        <main class="main-content">

            <!-- ENCABEZADO SUPERIOR DEL DASHBOARD -->
            <header class="dashboard-header fade-in">
                <h1>DASHBOARD</h1>

                <!-- INFORMACIÓN DEL ADMIN MOSTRADA A LA DERECHA -->
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div>
                        <p><strong>Administrador</strong></p>
                        <small>Admin</small>
                    </div>
                </div>
            </header>

            <!-- TARJETAS CON ESTADÍSTICAS PRINCIPALES -->
            <div class="stats-grid">

                <!-- TOTAL DE USUARIOS -->
                <div class="stat-card fade-in fade-in-delay-1">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <!-- VALOR DINÁMICO IMPRESO DESDE PHP -->
                    <div class="stat-number"><?php echo $totalUsuarios; ?></div>
                    <div class="stat-label">Usuarios Registrados</div>
                </div>

                <!-- TOTAL DE PRODUCTOS -->
                <div class="stat-card fade-in fade-in-delay-2">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-number"><?php echo $totalProductos; ?></div>
                    <div class="stat-label">Productos en Catálogo</div>
                </div>

                <!-- TOTAL DE PEDIDOS -->
                <div class="stat-card fade-in fade-in-delay-3">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-number"><?php echo $totalPedidos; ?></div>
                    <div class="stat-label">Pedidos Realizados</div>
                </div>

                <!-- TOTAL CARRITOS -->
                <div class="stat-card fade-in fade-in-delay-4">
                    <div class="stat-icon">
