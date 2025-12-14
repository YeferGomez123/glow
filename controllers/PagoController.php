<?php

// Carga automática de dependencias instaladas con Composer (PHPMailer, TCPDF, etc.)
require __DIR__ . '/../vendor/autoload.php';

// Incluye los modelos necesarios para procesar pagos y manejar el carrito.
include_once __DIR__ . '/../models/PagoModel.php';
include_once __DIR__ . '/../models/CarritoModel.php';

// Importa las clases de PHPMailer que se van a usar.
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Importa la librería TCPDF para generar archivos PDF.
use TCPDF;

class PagoController {

    // =========================================================================
    // MÉTODO: mostrarFormulario()
    // Muestra la página donde el usuario llena sus datos de pago.
    // =========================================================================
    public function mostrarFormulario() {
        // Carga la vista del formulario de pago.
        include '../views/pago.php';
    }

    // =========================================================================
    // MÉTODO: procesar()
    // Se ejecuta cuando el usuario envía el formulario de pago (POST).
    // =========================================================================
    public function procesar() {

        // Verifica que la solicitud sea de tipo POST (formulario enviado).
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Inicia la sesión para obtener datos del carrito.
            session_start();

            // Hace accesible la conexión a la base de datos.
            global $conn;

            // Crea instancias de los modelos de pago y carrito.
            $pagoModel = new PagoModel($conn);
            $carritoModel = new CarritoModel($conn);

            // Configura la zona horaria para fechas correctas (Bogotá).
            date_default_timezone_set('America/Bogota');

            // Obtiene los datos enviados desde el formulario.
            // Esto incluye información personal y de tarjeta.
            $datos = [
                'nombre' => $_POST['nombre'],
                'email' => $_POST['email_cliente'],
                'numero_tarjeta' => $_POST['numero_tarjeta'],
                'fecha_expiracion' => $_POST['fecha_expiracion'],
                'cvv' => $_POST['cvv']
            ];

            // ---------------------------------------------------------------------
            // 1. CALCULAR EL TOTAL REAL DEL PEDIDO
            // ---------------------------------------------------------------------

            // Carrito enviado desde JavaScript como JSON.
            $carrito_items = json_decode($_POST['carrito_json'], true);

            // Inicializa el total del pedido.
            $total_pedido = 0;

            // Recorre cada producto del carrito.
            foreach ($carrito_items as $item) {

                // Limpia el precio para convertirlo en número (quita puntos y comas).
                $precio_limpio = floatval(str_replace(['.', ','], '', $item['precio']));

                // Calcula el subtotal multiplicando precio * cantidad.
                $subtotal = $precio_limpio * $item['cantidad'];

                // Suma los subtotales al total final del pedido.
                $total_pedido += $subtotal;
            }

            // Guarda el total dentro del arreglo de datos a registrar en la BD.
            $datos['total'] = $total_pedido;

            // ---------------------------------------------------------------------
            // 2. GUARDAR EL PAGO EN LA BASE DE DATOS
            // ---------------------------------------------------------------------
            if ($pagoModel->guardar($datos)) {

                // -----------------------------------------------------------------
                // 3. GENERAR PDF DE FACTURA CON TCPDF
                // -----------------------------------------------------------------
                $pdf = new TCPDF();   // Crea un nuevo documento PDF.
                $pdf->AddPage();      // Agrega una página vacía.

                // Construye el HTML que se insertará en el PDF.
                $html = '
                <h1>Factura de Compra</h1>
                <p><strong>Número de Factura:</strong> GSU-' . uniqid() . '</p>
                <p><strong>Cliente:</strong> ' . htmlspecialchars($datos['nombre']) . '</p>
                <p><strong>Correo:</strong> ' . htmlspecialchars($datos['email']) . '</p>
                <p><strong>Fecha:</strong> ' . date("Y-m-d H:i:s") . '</p>

                <h3>Detalles del Pedido:</h3>

                <table>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unit.</th>
                    <th>Subtotal</th>
                </tr>';

                // Inserta cada producto en la tabla dentro del PDF.
                foreach ($carrito_items as $item) {

                    $precio_limpio = floatval(str_replace(['.', ','], '', $item['precio']));
                    $subtotal = $precio_limpio * $item['cantidad'];

                    // Agrega una fila con los datos del producto.
                    $html .= '
                    <tr>
                        <td>' . htmlspecialchars($item['nombre']) . '</td>
                        <td>' . $item['cantidad'] . '</td>
                        <td>$' . number_format($precio_limpio, 0, ',', '.') . '</td>
                        <td>$' . number_format($subtotal, 0, ',', '.') . '</td>
                    </tr>';
                }

                // Agrega la fila del total.
                $html .= '
                <tr>
                    <td colspan="3" style="text-align:right;"><strong>Total Pagado:</strong></td>
                    <td><strong>$' . number_format($total_pedido, 0, ',', '.') . '</strong></td>
                </tr>
                </table>';

                // Escribe el HTML dentro del PDF.
                $pdf->writeHTML($html, true, false, true, false, '');

                // Guarda el PDF en una variable (no en archivo físico).
                $pdfContent = $pdf->Output('factura.pdf', 'S');

                // -----------------------------------------------------------------
                // 4. ENVIAR MAIL CON PDF ADJUNTO USANDO PHPMailer
                // -----------------------------------------------------------------
                try {
                    $mail = new PHPMailer(true);

                    // Configuración del servidor SMTP (Gmail).
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'Glowshowupofficial@gmail.com';
                    $mail->Password = 'olnv lneg vugq kzmk';  // Contraseña / App-password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port = 465;

                    // Configura remitente.
                    $mail->setFrom('Glowshowupofficial@gmail.com', 'Glow Show Up');

                    // Destinatario: el cliente que realizó la compra.
                    $mail->addAddress($datos['email'], $datos['nombre']);

                    // Adjunta el PDF generado.
                    $mail->addStringAttachment($pdfContent, 'Factura_GlowRiders.pdf');

                    // Configuración del correo.
                    $mail->isHTML(true);
                    $mail->Subject = 'nConfirmacion de tu compra';
                    $mail->Body = "<h1>¡Gracias por comprar, " . htmlspecialchars($datos['nombre']) . "!</h1>";

                    // Envía el correo.
                    $mail->send();

                } catch (Exception $e) {
                    // El catch está vacío para evitar errores visibles si falla el correo.
                }

                // -----------------------------------------------------------------
                // 5. LIMPIAR EL CARRITO DE LA BASE DE DATOS TRAS EL PAGO
                // -----------------------------------------------------------------
                $session_id = session_id();
                $carritoModel->limpiarPorSession($session_id);

                // -----------------------------------------------------------------
                // 6. REDIRECCIONAR A LA PÁGINA DE PAGO EXITOSO
                // -----------------------------------------------------------------
                header('Location: pago_exitoso.html');
                exit();
            }
        }
    }
}
?>
