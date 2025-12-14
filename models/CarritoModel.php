<?php
// models/CarritoModel.php
// Este archivo contiene la lógica de base de datos relacionada con el carrito de compras.

class CarritoModel {

    private $conn; 
    // Variable donde se guardará la conexión a la base de datos.

    public function __construct($db) {
        // Constructor que recibe una conexión a la base de datos.
        // La almacena en la propiedad $conn para usarla en las consultas.
        $this->conn = $db;
    }

    // =========================================================================
    // FUNCIÓN: sincronizar()
    // Guarda el carrito del usuario en la base de datos mientras navega por la web.
    // Se usa cada vez que el usuario agrega, elimina o cambia cantidades.
    // =========================================================================
    public function sincronizar($session_id, $carrito) {

        // 1. Elimina los productos del carrito anterior que tenía la misma sesión.
        //    Esto asegura que se guarde la versión más reciente del carrito.
        $sql_delete = "DELETE FROM carritos WHERE session_id = ?";
        $stmt_delete = $this->conn->prepare($sql_delete);
        $stmt_delete->bind_param("s", $session_id); // "s" → string
        $stmt_delete->execute();
        $stmt_delete->close();

        // 2. Inserta nuevamente todos los productos actualizados del carrito.
        //    Esta lógica reemplaza por completo el carrito anterior.
        if (!empty($carrito)) {

            // Consulta SQL para insertar cada producto.
            $sql_insert = "INSERT INTO carritos (session_id, producto_id, cantidad) 
                           VALUES (?, ?, ?)";
            $stmt_insert = $this->conn->prepare($sql_insert);

            // Recorre todos los productos del arreglo recibido.
            foreach ($carrito as $producto) {

                // Convierte los valores recibidos a enteros por seguridad.
                $producto_id = intval($producto['id']);
                $cantidad = intval($producto['cantidad']);

                // "sii" → sesión (string), producto_id (int), cantidad (int)
                $stmt_insert->bind_param("sii", $session_id, $producto_id, $cantidad);

                // Inserta el registro en la base de datos.
                $stmt_insert->execute();
            }

            // Cierra el statement después de insertar todos los registros.
            $stmt_insert->close();
        }

        // Retorna true para indicar que la sincronización se completó correctamente.
        return true;

    } // Fin de la función sincronizar()

    

    // =========================================================================
    // FUNCIÓN: limpiarPorSession()
    // Se usa DESPUÉS de que el usuario paga, para vaciar completamente su carrito.
    // =========================================================================
    public function limpiarPorSession($session_id) {

        // Eliminación de todos los productos del carrito asociados a la sesión.
        $sql = "DELETE FROM carritos WHERE session_id = ?";
        $stmt = $this->conn->prepare($sql);

        // Se envía el session_id a la consulta.
        $stmt->bind_param("s", $session_id);

        // Ejecuta la eliminación y devuelve true/false según el resultado.
        return $stmt->execute();
    } // Fin de la función limpiarPorSession()


} // Fin de la clase CarritoModel
?>