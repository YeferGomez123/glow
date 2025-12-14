<?php
// services/agregar_producto.php

include __DIR__ . '/../config/conexion.php';

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$talla = $_POST['talla'];
$color = $_POST['color'];
$imagen_url = $_POST['imagen_url']; // <-- NUEVA VARIABLE AGREGADA

// Corrección de sintaxis SQL (quitando la coma extra e incluyendo imagen_url)
// Todos los campos de texto (nombre, talla, color, imagen_url) deben ir entre comillas simples.
$sql = "INSERT INTO catalogo_principal (nombre, precio, stock, talla, color, imagen_url) 
        VALUES ('$nombre', $precio, $stock, '$talla', '$color', '$imagen_url')";

// Se añade manejo de errores para saber si la consulta falla
if ($conn->query($sql) === TRUE) {
    header("Location: ../Pages/Actualizar_Catalogo.php");
    exit(); // Es fundamental para detener la ejecución
} else {
    echo "Error al agregar producto: " . $conn->error;
}
?>