<?php
// models/ProductoModel.php

// Definición de la clase ProductoModel, encargada de gestionar operaciones sobre productos en la base de datos.
class ProductoModel {
    private $conn; // Propiedad para almacenar la conexión a la base de datos.

    // Constructor que recibe la conexión y la asigna a la propiedad interna.
    public function __construct($db) {
        $this->conn = $db;
    }

    // Método que obtiene todos los registros de la tabla 'productos'.
    public function obtenerTodos() {
        $query = "SELECT * FROM productos"; // Consulta para traer todos los productos.
        $result = $this->conn->query($query); // Ejecución de la consulta.
        return $result->fetch_all(MYSQLI_ASSOC); // Devuelve los resultados como un arreglo asociativo.
    }

    // Método para crear un nuevo producto.
    public function crear($nombre, $precio, $stock) {
        // Consulta con parámetros para evitar inyección SQL.
        $sql = "INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql); // Preparación de la consulta.
        // "sdi" indica los tipos de datos: string, double, integer.
        $stmt->bind_param("sdi", $nombre, $precio, $stock); // Asigna valores a los parámetros.
        return $stmt->execute(); // Ejecuta la sentencia y devuelve true/false.
    }

    // Método para actualizar un producto existente por ID.
    public function actualizar($id, $nombre, $precio, $stock) {
        $query = "UPDATE productos SET nombre = ?, precio = ?, stock = ? WHERE id = ?"; // Consulta de actualización.
        $stmt = $this->conn->prepare($query); // Preparación de la consulta.
        // "sdii" indica: string, double, integer, integer.
        $stmt->bind_param("sdii", $nombre, $precio, $stock, $id); // Asociar valores a los parámetros.
        return $stmt->execute(); // Ejecuta la actualización.
    }

    // Método para eliminar un producto por ID.
    public function eliminar($id) {
        $sql = "DELETE FROM productos WHERE id = ?"; // Consulta de eliminación.
        $stmt = $this->conn->prepare($sql); // Preparación de la consulta.
        // "i" indica un valor entero.
        $stmt->bind_param("i", $id); // Vincula el ID al parámetro.
        return $stmt->execute(); // Ejecuta la eliminación.
    }

    // Método que obtiene productos desde la tabla 'catalogo_principal'.
    public function obtenerCatalogoPrincipal() {
        $query = "SELECT 
                    id_producto AS id, 
                    nombre, 
                    precio, 
                    imagen_url AS imagen
                  FROM catalogo_principal 
                  ORDER BY id_producto DESC"; // Consulta que selecciona campos renombrados y ordena de mayor a menor ID.
                  
        $result = $this->conn->query($query); // Ejecuta la consulta.
        
        $productos_catalogo = []; // Arreglo para almacenar los resultados procesados.

        // Verifica si hay resultados.
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { // Recorre cada fila de resultados.
                $productos_catalogo[] = $row; // Agrega la fila al arreglo final.
            }
        }

        return $productos_catalogo; // Devuelve el listado de productos del catálogo principal.
    }
}
?>
