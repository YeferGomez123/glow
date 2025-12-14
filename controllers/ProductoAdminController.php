<?php
// controllers/ProductoAdminController.php
// Este archivo controla las acciones administrativas relacionadas con productos.

include_once __DIR__ .'/../models/ProductoModel.php';
// Se incluye el modelo ProductoModel, encargado de interactuar con la base de datos.

class ProductoAdminController {

    private $model; 
    // Variable para almacenar la instancia del modelo ProductoModel.

    public function __construct($db) {
        // Constructor que recibe la conexión a la base de datos.
        // Se crea una instancia del modelo pasándole la conexión.
        $this->model = new ProductoModel($db);
    }

    // =========================================================================
    // MÉTODO: index()
    // Muestra la lista de productos en la vista admin_productos.php
    // =========================================================================
    public function index() {
        // Obtiene todos los productos desde la base de datos usando el modelo.
        $productos = $this->model->obtenerTodos();

        // Carga la vista donde se muestra la tabla de productos.
        include_once __DIR__ .'/../views/admin_productos.php';
    }

    // =========================================================================
    // MÉTODO: agregar()
    // Maneja la creación de un nuevo producto desde un formulario.
    // =========================================================================
    public function agregar() {
        // Verifica si el formulario fue enviado por el método POST.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Llama a la función crear() del modelo y le pasa los datos recibidos.
            $this->model->crear($_POST['nombre'], $_POST['precio'], $_POST['stock']);
        }

        // Después de agregar, redirige de nuevo a la lista de productos.
        header('Location: index.php?route=adminProductos');
    }

    // =========================================================================
    // MÉTODO: actualizar()
    // Actualiza un producto existente con los datos enviados por formulario.
    // =========================================================================
    public function actualizar() {

        // Verifica si el formulario fue enviado con POST.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Envía los datos al modelo para que ejecuten la actualización en la BD.
            $this->model->actualizar($_POST['id'], $_POST['nombre'], $_POST['precio'], $_POST['stock']);
        }

        // Luego de actualizar, redirige nuevamente a la lista de productos.
        header('Location: index.php?route=adminProductos');
    }

    // =========================================================================
    // MÉTODO: eliminar()
    // Elimina un producto por su ID (enviado por GET).
    // =========================================================================
    public function eliminar() {

        // Verifica que se haya enviado un ID por la URL.
        if (isset($_GET['id'])) {

            // Llama al modelo para borrar el producto con ese ID.
            $this->model->eliminar($_GET['id']);
        }

        // Después de eliminar, redirige a la sección de administración.
        header('Location: index.php?route=adminProductos');
    }
}
?>
