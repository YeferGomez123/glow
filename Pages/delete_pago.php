<?php
$servername = "localhost";  // Nombre del servidor donde está MySQL
$username = "root";         // Usuario de la base de datos
$password = "";             // Contraseña del usuario MySQL
$dbname = "prueba";         // Nombre de la base de datos

// Crear una conexión usando MySQLi
// Aquí se está creando un OBJETO, pero NO es POO del programador,
// es simplemente la forma normal en la que MySQLi trabaja.
$conn = new mysqli($servername, $username, $password, $dbname);

// Validar si hubo un error al conectar
if ($conn->connect_error) { 
    die("Error: " . $conn->connect_error);  // Si falla, muestra el error y detiene el script
}

// Validar si recibió un parámetro 'id' desde la URL
// Ejemplo: eliminar.php?id=10
if(isset($_GET['id'])) {

    // Convertir el valor recibido a entero para evitar inyecciones SQL
    $id = intval($_GET['id']);

    // Ejecutar consulta para eliminar el registro en la tabla 'pagos'
    // DELETE elimina DEFINITIVAMENTE el registro donde el id coincida
    $conn->query("DELETE FROM pagos WHERE id = $id");
}

// Redireccionar al usuario nuevamente a pedidos.php
// Esto evita que el usuario se quede en esta página sin contenido
header("Location: pedidos.php");

// Finaliza el script inmediatamente
exit;
?>

