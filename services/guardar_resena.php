<?php
// Desde services/ subir a raíz y entrar a config/
include __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $calificacion = $_POST['rating'] ?? null;
    $titulo = trim($_POST['titulo'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');
    $nombre = trim($_POST['nombre_publico'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $fecha = date("Y-m-d H:i:s");

    // Validación básica
    if (empty($calificacion) || empty($titulo) || empty($comentario) || empty($nombre) || empty($correo)) {
        die("❌ Error: Todos los campos son obligatorios.");
    }

    // Validar calificación (1-5)
    if ($calificacion < 1 || $calificacion > 5) {
        die("❌ Error: Calificación inválida.");
    }

    try {
        // Insertar la reseña SIN imagen
        $stmt = $conn->prepare("INSERT INTO resenas (calificacion, titulo, comentario, nombre, correo, fecha) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $calificacion, $titulo, $comentario, $nombre, $correo, $fecha);

        if ($stmt->execute()) {
            // Redirigir a gracias.html que está en Pages/
            header("Location: ../Pages/gracias.html");
            exit;
        } else {
            throw new Exception($stmt->error);
        }

    } catch (Exception $e) {
        error_log("Error guardando reseña: " . $e->getMessage());
        die("❌ Error al guardar la reseña. Por favor intenta nuevamente.");
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        $conn->close();
    }
} else {
    // Si acceden directamente sin POST, redirigir al formulario
    header("Location: ../Pages/reseñas.html");
    exit;
}
?>
```

**Resumen de las rutas corregidas:**
```
GLOW/
├── Pages/
│   ├── reseñas.html  👈 Tu formulario
│   └── gracias.html
├── services/
│   └── guardar_resena.php  👈 Procesa el formulario
└── config/
    └── conexion.php