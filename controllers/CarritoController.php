<?php
// controllers/CarritoController.php
// Este archivo define el controlador encargado de manejar las acciones del carrito de compras.

include_once __DIR__ . '/../models/CarritoModel.php';
// Incluye el archivo del modelo CarritoModel, que contiene las funciones que interactúan con la base de datos.

class CarritoController {
    // Esta clase contiene todas las funciones relacionadas con el carrito.

    // ========================================================================
    // MÉTODO: mostrar()
    // ========================================================================
    public function mostrar() {
        // Este método muestra la vista del carrito al usuario.
        // "include" simplemente carga el archivo PHP que contiene el diseño y la lógica del frontend del carrito.
        include __DIR__ . '/../views/carrito.php';
    }

    // ========================================================================
    // MÉTODO: sincronizar()
    // Este método recibe desde JavaScript los datos del carrito y los guarda
    // en la base de datos vinculados a la sesión del usuario.
    // ========================================================================
    public function sincronizar() {
        session_start();
        // Inicia la sesión para poder obtener el ID de sesión del usuario.
        // Esto permite identificar a qué usuario pertenece el carrito.

        global $conn;
        // Se usa "$conn" como conexión global a la base de datos.

        // Obtiene el contenido enviado por JavaScript (fetch API).
        // "php://input" contiene los datos enviados en formato JSON.
        $data = json_decode(file_get_contents('php://input'), true);

        // Extrae el arreglo del carrito enviado desde el frontend.
        // Ejemplo: productos, cantidades, precios, etc.
        $carrito_data = $data['carrito'];

        // Obtiene el ID único de la sesión del usuario.
        // Esto permite saber qué carrito pertenece a quién.
        $session_id = session_id();

        // Crea una instancia del modelo CarritoModel, pasándole la conexión a la BD.
        $carritoModel = new CarritoModel($conn);

        // Llama a la función sincronizar() del modelo para guardar o actualizar el carrito en la BD.
        $carritoModel->sincronizar($session_id, $carrito_data);

        // Prepara la respuesta que será enviada de vuelta al archivo JavaScript del frontend.
        // Esto le dice al frontend que la operación se realizó correctamente.
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success']);
    }
}
?>
