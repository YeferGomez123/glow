<?php
// Definición de la clase UsuarioModel, encargada de manejar operaciones relacionadas con usuarios.
class UsuarioModel {

    private $conn; // Propiedad privada donde se almacenará la conexión a la base de datos.

    // Constructor que recibe la conexión y la guarda en la propiedad interna.
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Método para obtener todos los usuarios de la base de datos.
    public function obtenerUsuarios() {
        // Consulta SQL que selecciona campos específicos de la tabla 'usuarios'
        // y ordena los resultados por ID de forma descendente.
        $sql = "SELECT id, nombre, email, telefono, fecha_registro, rol 
                FROM usuarios ORDER BY id DESC";

        // Ejecuta la consulta utilizando la conexión almacenada.
        $result = $this->conn->query($sql);

        $usuarios = []; // Arreglo que almacenará los usuarios obtenidos.

        // Verifica que la consulta retornó resultados y que tiene filas.
        if ($result && $result->num_rows > 0) {
            // Recorre cada fila del resultado como un arreglo asociativo.
            while ($fila = $result->fetch_assoc()) {
                $usuarios[] = $fila; // Añade cada usuario al arreglo final.
            }
        }

        return $usuarios; // Devuelve el listado completo de usuarios.
    }
}
?>

