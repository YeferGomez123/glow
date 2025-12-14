<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/../config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Update
    $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE email = ?");
    $stmt->bind_param("ss", $password, $email);

    if ($stmt->execute()) {
        echo "✅ Contraseña actualizada correctamente. Ya puedes iniciar sesión.";
    } else {
        echo "❌ Error al actualizar contraseña.";
    }
}
?>
