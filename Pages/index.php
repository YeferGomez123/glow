<?php
// routes.php

// ---------------------------------------------------------------
// Carga automática de Composer (si usas librerías como Stripe, PHPMailer, etc.)
// ---------------------------------------------------------------
require __DIR__ . '/../vendor/autoload.php';

// ---------------------------------------------------------------
// Carga la conexión a la base de datos (archivo que contiene $conn)
// ---------------------------------------------------------------
include __DIR__ . '/../config/conexion.php';

// ---------------------------------------------------------------
// Lee la ruta enviada por URL. Ejemplo: routes.php?route=catalogo
// Si no existe 'route', usa 'inicio' como valor por defecto.
// ---------------------------------------------------------------
$route = $_GET['route'] ?? 'inicio';

// ---------------------------------------------------------------
// SISTEMA DE ENRUTAMIENTO
// Según el valor de $route, carga el controlador y ejecuta la función adecuada.
// ---------------------------------------------------------------
switch ($route) {

    // -----------------------------------------------------------
    // --- CATÁLOGO DE PRODUCTOS ---
    // Muestra todos los productos disponibles
    // -----------------------------------------------------------
    case 'catalogo':
        include __DIR__ . '/../controllers/ProductoController.php'; // carga el controlador
        $controller = new ProductoController();                     // crea instancia
        $controller->mostrarCatalogo();                             // ejecuta método
        break;

    // -----------------------------------------------------------
    // --- CARRITO DE COMPRAS ---
    // -----------------------------------------------------------
    case 'carrito':
        include __DIR__ . '/../controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->mostrar();  // muestra el carrito
        break;

    // Sincroniza carrito entre navegador (localStorage) y servidor (BD)
    case 'sincronizarCarrito':
        include __DIR__ . '/../controllers/CarritoController.php';
        $controller = new CarritoController();
        $controller->sincronizar();
        break;

    // -----------------------------------------------------------
    // --- PAGOS ---
    // Mostrar formulario de pago
    // -----------------------------------------------------------
    case 'pago':
        include __DIR__ . '/../controllers/PagoController.php';
        $controller = new PagoController();
        $controller->mostrarFormulario();
        break;

    // Procesar el pago cuando el usuario envía el formulario
    case 'procesarPago':
        include __DIR__ . '/../controllers/PagoController.php';
        $controller = new PagoController();
        $controller->procesar();
        break;

    // -----------------------------------------------------------
    // --- ADMINISTRACIÓN DE PRODUCTOS ---
    // Panel para agregar/editar/eliminar productos
    // -----------------------------------------------------------
    case 'adminProductos':
        include __DIR__ . '/../controllers/ProductoAdminController.php';
        $controller = new ProductoAdminController($conn); // se pasa conexión a la BD
        $controller->index();                             // muestra panel admin
        break;

    // -----------------------------------------------------------
    // --- RUTA POR DEFECTO ---
    // Si alguien entra a routes.php sin parámetro route,
    // se redirige automáticamente al archivo principal del sitio (index.html)
    // -----------------------------------------------------------
    default:
        header("Location: index.html");
        exit;
}

