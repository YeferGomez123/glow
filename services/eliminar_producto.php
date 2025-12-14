<?php
include __DIR__ . '/../config/conexion.php';
$id = $_GET['id'];
$sql = "DELETE FROM productos WHERE id=$id";
$conn->query($sql);

header("Location: ../Pages/productos.php");
?>
