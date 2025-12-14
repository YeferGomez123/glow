<?php
$email = $_GET["email"] ?? null;

if (!$email) {
    echo "Correo inválido";
    exit;
}
?>

<h2>Restablecer contraseña</h2>

<form action="../services/actualizar_password.php" method="POST">
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

    <label>Nueva contraseña:</label>
    <input type="password" name="password" required>

    <button type="submit">Actualizar contraseña</button>
</form>
