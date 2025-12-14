<?php
include __DIR__ . '/../config/conexion.php';

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$precio_oferta = $_POST['precio_oferta'];

$sql = "INSERT INTO productos (nombre, precio, stock) VALUES ('$nombre', '$precio', '$stock', '$precio_oferta')";
$conn->query($sql);

header("Location: ../Pages/productos.php");
?>
