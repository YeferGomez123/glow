<?php
session_start(); // Inicia la sesión para guardar datos del usuario

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Solo procesa si viene del formulario
    include __DIR__ . '/../config/conexion.php'; // Conexión a la base de datos

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Buscar al usuario por email
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verificar si existe exactamente 1 usuario
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        // Contraseña guardada en la BD
        $passwordBD = $usuario["password"];

        // Detectar si la contraseña está hasheada
        // password_get_info devuelve info del hash
        // Si "algo" es 0 → NO es hash (es texto plano)
        $es_hash = password_get_info($passwordBD)["algo"] !== 0;

        // Esta variable nos dirá si la contraseña es correcta
        $credencial_correcta = false;

        // -----------------------------
        // 1. SI LA CONTRASEÑA ESTÁ HASHEADA
        // -----------------------------
        if ($es_hash) {
            // Verificar hash correctamente
            if (password_verify($password, $passwordBD)) {
                $credencial_correcta = true;
            }

            // -----------------------------
            // 2. SI LA CONTRASEÑA NO ESTÁ HASHEADA (ADMIN o usuarios viejos)
            // -----------------------------
        } else {
            // Comparación en texto plano (solo para contraseñas viejas)
            if ($password === $passwordBD) {
                $credencial_correcta = true;
            }
        }

        // Si la credencial es correcta inicia sesión
        if ($credencial_correcta) {

            // Guardar datos en sesión
            $_SESSION["usuario"] = $usuario["nombre"];
            $_SESSION["rol"] = $usuario["rol"];

            // Redirigir según rol
            if ($usuario["rol"] === 'admin') {
                header("Location: dashboard.php"); // Admin va al panel
            } else {
                header("Location: bienvenida.php"); // Clientes a su bienvenida
            }
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=1");
            exit();
        }
    } else {
        // Usuario no encontrado
        header("Location: login.php?error=2");
        exit();
    }
}

// Si entraron a este archivo sin usar POST, redirigir al login
header("Location: login.php");
exit();