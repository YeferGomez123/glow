<?php
// services/actualizar_producto.php (VERSION SEGURA)

include __DIR__ . '/../config/conexion.php';

// Sanear las variables al recibirlas
$id = (int)$_POST['id'];
$stock = (int)$_POST['stock'];
$precio = (float)$_POST['precio'];

// Usar real_escape_string para el string y manejar el precio_oferta
$nombre = $conn->real_escape_string($_POST['nombre']); 
$precio_oferta_recibido = $_POST['precio_oferta'] ?? ''; // Recibir valor o vacío

// Lógica para SQL: si está vacío, se envía NULL (sin comillas)
$precio_oferta_sql = empty($precio_oferta_recibido) ? 'NULL' : (float)$precio_oferta_recibido;


$query = "UPDATE productos SET 
            nombre = '$nombre',
            precio = $precio,
            stock = $stock,
            precio_oferta = $precio_oferta_sql
          WHERE id = $id";

if ($conn->query($query) === TRUE) {
    header("Location: ../Pages/productos.php"); 
    exit();
} else {
    echo "Error al actualizar: " . $conn->error;
}
?>