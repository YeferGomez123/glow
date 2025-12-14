<?php
// services/eliminar_catalogo.php
include __DIR__ . '/../config/conexion.php';

// Línea 7: Espera 'id_producto' y lo almacena en $id
$id = $_GET['id_producto']; 

// CORRECCIÓN: Usar la variable $id en la consulta.
$sql = "DELETE FROM catalogo_principal WHERE id_producto=$id"; 

if ($conn->query($sql) === TRUE) {
    header("Location: ../Pages/Actualizar_Catalogo.php");
    exit();
} else {
    // Si falla, muestra el error real de la base de datos
    echo "Error al eliminar: " . $conn->error . "<br>Query: " . $sql;
}
?>