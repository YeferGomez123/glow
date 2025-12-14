<?php
// -------------------------------------------------------------
// 1. Conexión a la base de datos
// -------------------------------------------------------------
include __DIR__ . '/../config/conexion.php';
// Importa el archivo donde tienes creada tu conexión a MySQL.
// __DIR__ obtiene la ruta actual del archivo, garantizando que
// siempre encuentre la carpeta config sin importar desde dónde se ejecute.



// -------------------------------------------------------------
// 2. Verifica que el formulario se haya enviado por POST
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // ---------------------------------------------------------
    // 3. Recoger datos del formulario enviados por el usuario
    // ---------------------------------------------------------
    $producto_id = $_POST['producto_id'] ?? null;  
    // ID del producto al que pertenece la reseña

    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    // Nombre de la persona que deja la reseña
    // trim() elimina espacios al inicio y al final

    $calificacion = $_POST['calificacion'] ?? null;
    // Número del 1 al 5

    $comentario = trim($_POST['comentario'] ?? '');
    // Comentario escrito por el usuario (opcional)



    // ---------------------------------------------------------
    // 4. Validaciones básicas para evitar errores
    // ---------------------------------------------------------

    // Validación: el producto es obligatorio
    if (empty($producto_id)) {
        die("❌ Error: Debes seleccionar un producto.");
        // die() detiene la ejecución inmediatamente
    }

    // Validación: el nombre es obligatorio
    if (empty($nombre_usuario)) {
        die("❌ Error: El nombre es obligatorio.");
    }

    // Validación: debe haber seleccionado una calificación
    if (empty($calificacion)) {
        die("❌ Error: La calificación es obligatoria.");
    }

    // Validación adicional: que la calificación esté entre 1 y 5
    if ($calificacion < 1 || $calificacion > 5) {
        die("❌ Error: Calificación inválida.");
    }



    // ---------------------------------------------------------
    // 5. Intentar guardar la reseña en la base de datos
    // ---------------------------------------------------------
    try {

        // Preparamos el INSERT con las columnas en orden correcto
        // resenas = tabla donde guardas reseñas
        // Columnas: producto_id, nombre_usuario, calificacion, comentario
        $stmt = $conn->prepare("
            INSERT INTO resenas (producto_id, nombre_usuario, calificacion, comentario) 
            VALUES (?, ?, ?, ?)
        ");

        // bind_param enlaza los valores de forma segura
        // "isis" significa:
        // i = integer (producto_id)
        // s = string  (nombre_usuario)
        // i = integer (calificacion)
        // s = string  (comentario)
        $stmt->bind_param("isis", $producto_id, $nombre_usuario, $calificacion, $comentario);


        // Ejecutar el INSERT
        if ($stmt->execute()) {
            // Si todo sale bien → redirige a la página de agradecimiento
            header("Location: gracias.html");
            exit;
        } else {
            // Si hubo error en la ejecución
            throw new Exception($stmt->error);
        }


    } catch (Exception $e) {
        // Cualquier error se captura aquí
        error_log("Error guardando reseña: " . $e->getMessage());
        // Se registra en el log del servidor (buena práctica)

        echo "❌ Error al guardar la reseña: " . $e->getMessage();
        echo "<br><br><a href='reseñas.html'>Volver al formulario</a>";

    } finally {
        // ---------------------------------------------------------
        // 6. Cerrar conexiones para evitar fugas de memoria
        // ---------------------------------------------------------
        if (isset($stmt)) {
            $stmt->close();
        }
        $conn->close();
    }



} else {
    // -------------------------------------------------------------
    // 7. Si alguien entra directamente a este archivo sin enviar POST,
    //    se le redirige automáticamente al formulario.
    // -------------------------------------------------------------
    header("Location: reseñas.html");
    exit;
}
?>
