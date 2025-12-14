<?php
// Enable error reporting to see any issues
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include __DIR__ . '/../config/conexion.php'; // Make sure this path is correct

// Get the unique ID for this user's session
$session_id = session_id();

// Get the JSON data sent from carrito.js
$data = json_decode(file_get_contents('php://input'), true);

// Check if the cart data was received correctly
if (isset($data['carrito'])) {
    $carrito = $data['carrito'];

    // First, delete all old cart entries for this user to start fresh
    $sql_delete = "DELETE FROM carritos WHERE session_id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("s", $session_id);
    $stmt_delete->execute();
    $stmt_delete->close();

    // Now, insert the updated cart items, if any
    if (!empty($carrito)) {
        $sql_insert = "INSERT INTO carritos (session_id, producto_id, cantidad) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);

        foreach ($carrito as $producto) {
            // Ensure data is of the correct type
            $producto_id = intval($producto['id']);
            $cantidad = intval($producto['cantidad']);
            $stmt_insert->bind_param("sii", $session_id, $producto_id, $cantidad);
            $stmt_insert->execute();
        }
        $stmt_insert->close();
    }
    
    $conn->close();

    // Send a success response back to the JavaScript
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Cart updated in DB.']);

} else {
    // If no cart data was sent, send an error response
    header('Content-Type: application/json');
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'No cart data received.']);
}
?>