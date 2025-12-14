<?php

// Incluye el modelo UsuarioModel, encargado de manejar consultas a la base de datos
// relacionadas con los usuarios.
include_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController {

    // =========================================================================
    // MÉTODO: lista()
    // Obtiene desde la base de datos todos los usuarios y carga la vista que los muestra.
    // =========================================================================
    public function lista() {

        global $conn;
        // Hace accesible la conexión a la base de datos ($conn) dentro del método.

        // Crea una instancia del modelo de usuarios, pasándole la conexión a la BD.
        $usuarioModel = new UsuarioModel($conn);

        // Llama al método obtenerUsuarios() del modelo para traer todos los registros.
        $usuarios = $usuarioModel->obtenerUsuarios();

        // Carga la vista donde se mostrará la tabla con los usuarios.
        include __DIR__ . '/../views/usuarios.php';
    }
}
?>

