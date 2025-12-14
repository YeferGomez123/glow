<?php
// models/PagoModel.php
// Este archivo contiene la lógica de base de datos relacionada con los pagos.

class PagoModel {

    private $conn; 
    // Variable donde se guarda la conexión a la base de datos.

    public function __construct($db) {
        // Constructor que recibe la conexión a la base de datos.
        // Se guarda en $this->conn para poder usarla en las consultas SQL.
        $this->conn = $db;
    }

    // =========================================================================
    // FUNCIÓN: guardar($datos)
    // Inserta en la base de datos la información de un pago realizado.
    // =========================================================================
    public function guardar($datos) {

        // Consulta SQL que inserta los datos en la tabla "pagos".
        // NOW() genera automáticamente la fecha y hora exacta del pago.
        $sql = "INSERT INTO pagos 
                (nombre, email, total, numero_tarjeta, fecha_expiracion, cvv, fecha_pago) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        // Prepara la consulta para evitar inyecciones SQL.
        $stmt = $this->conn->prepare($sql);

        // En bind_param:
        // "s s d s s s" representa el tipo de cada dato:
        // - s → string (nombre)
        // - s → string (email)
        // - d → double / número decimal (total)
        // - s → string (número de tarjeta)
        // - s → string (fecha expiración)
        // - s → string (cvv)
        $stmt->bind_param("ssdsss", 
            $datos['nombre'],          // Nombre del cliente
            $datos['email'],           // Correo del cliente
            $datos['total'],           // Total calculado del pago
            $datos['numero_tarjeta'],  // Número de la tarjeta ingresada
            $datos['fecha_expiracion'],// Fecha de expiración de la tarjeta
            $datos['cvv']              // Código de seguridad
        );

        // Ejecuta la consulta para guardar el pago y devuelve true si todo sale bien.
        return $stmt->execute();
    }
}
?>
