<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Crear cuenta - Glow RIDERS</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php
$mensaje = "";
$tipo_mensaje = ""; // 'error' o 'success'

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $conexion = new mysqli("localhost", "root", "", "prueba");

  if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
  }

  // Recoger y limpiar datos
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);
  $nombre = trim($_POST["nombre"]);
  $apellidos = trim($_POST["apellidos"]);
  $prefijo = trim($_POST["prefijo"]);
  $telefono = trim($_POST["telefono"]);
  $telefonoCompleto = $prefijo . $telefono;
  $novedades = isset($_POST["novedades"]) ? 1 : 0;

  // ============================================
  // VALIDACIONES DEL LADO DEL SERVIDOR
  // ============================================
  
  $errores = [];

  // 1. Validar EMAIL
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo electrónico no es válido";
  }

  // 2. Validar CONTRASEÑA (mínimo 6 caracteres)
  if (strlen($password) < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres";
  }

  // 3. Validar NOMBRE (solo letras y espacios, sin números ni símbolos)
  if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $nombre)) {
    $errores[] = "El nombre solo puede contener letras y espacios";
  }
  if (strlen($nombre) < 2) {
    $errores[] = "El nombre debe tener al menos 2 caracteres";
  }

  // 4. Validar APELLIDOS (solo letras y espacios)
  if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u", $apellidos)) {
    $errores[] = "Los apellidos solo pueden contener letras y espacios";
  }
  if (strlen($apellidos) < 2) {
    $errores[] = "Los apellidos deben tener al menos 2 caracteres";
  }

  // 5. Validar TELÉFONO (solo números, entre 7 y 15 dígitos)
  if (!preg_match("/^[0-9]{7,15}$/", $telefono)) {
    $errores[] = "El teléfono debe contener solo números (7-15 dígitos)";
  }

  // Si hay errores de validación, mostrarlos
  if (!empty($errores)) {
    $mensaje = implode("<br>", $errores);
    $tipo_mensaje = "error";
  } else {
    // 6. Verificar si el CORREO ya existe
    $verifica_email = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $verifica_email->bind_param("s", $email);
    $verifica_email->execute();
    $verifica_email->store_result();

    // 7. Verificar si el TELÉFONO ya existe
    $verifica_telefono = $conexion->prepare("SELECT id FROM usuarios WHERE telefono = ?");
    $verifica_telefono->bind_param("s", $telefonoCompleto);
    $verifica_telefono->execute();
    $verifica_telefono->store_result();

    if ($verifica_email->num_rows > 0) {
      $mensaje = "Este correo electrónico ya está registrado";
      $tipo_mensaje = "error";
    } elseif ($verifica_telefono->num_rows > 0) {
      $mensaje = "Este número de teléfono ya está registrado";
      $tipo_mensaje = "error";
    } else {
      // Todo OK - Insertar usuario
      // IMPORTANTE: En producción usa password_hash() para seguridad
      $password_hash = password_hash($password, PASSWORD_DEFAULT);
      
      $stmt = $conexion->prepare("INSERT INTO usuarios (email, password, nombre, apellidos, telefono, novedades) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("sssssi", $email, $password_hash, $nombre, $apellidos, $telefonoCompleto, $novedades);

      if ($stmt->execute()) {
        echo "<script>
          document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('mensaje-exito').style.display = 'flex';
          });
        </script>";
      } else {
        $mensaje = "Error al registrar: " . $stmt->error;
        $tipo_mensaje = "error";
      }

      $stmt->close();
    }

    $verifica_email->close();
    $verifica_telefono->close();
  }

  $conexion->close();
}
?>

<style>
  :root {
    --neon-cyan: #00fff7;
    --neon-magenta: #ff00ff;
    --neon-yellow: #ffff00;
    --neon-green: #39ff14;
    --dark-bg: #0a0a0a;
    --dark-secondary: #1a1a1a;
    --dark-card: #141414;
    --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: 'Rajdhani', sans-serif;
    background: var(--dark-bg);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
  }

  body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
      linear-gradient(90deg, rgba(0, 255, 247, 0.03) 1px, transparent 1px),
      linear-gradient(rgba(0, 255, 247, 0.03) 1px, transparent 1px);
    background-size: 50px 50px;
    z-index: 0;
    pointer-events: none;
  }

  body::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: repeating-linear-gradient(
      0deg,
      rgba(0, 0, 0, 0.1),
      rgba(0, 0, 0, 0.1) 1px,
      transparent 1px,
      transparent 2px
    );
    pointer-events: none;
    z-index: 9999;
    opacity: 0.1;
  }

  .container {
    display: flex;
    flex-direction: row;
    min-height: 100vh;
    position: relative;
    z-index: 1;
  }

  .imagen-lado {
    flex: 1;
    background: url('imagenes/imagenregistro.png') no-repeat center center;
    background-size: cover;
    position: relative;
    min-height: 100vh;
  }

  .imagen-lado::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 255, 247, 0.2) 0%, rgba(255, 0, 255, 0.2) 100%);
  }

  .formulario {
    flex: 1;
    background: rgba(20, 20, 20, 0.95);
    backdrop-filter: blur(20px);
    padding: 60px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: -5px 0 30px rgba(0, 255, 247, 0.3);
    border-left: 2px solid var(--neon-cyan);
    position: relative;
    overflow-y: auto;
  }

  .formulario::before {
    content: '';
    position: absolute;
    top: -100%;
    left: 0;
    width: 3px;
    height: 100%;
    background: linear-gradient(180deg, transparent, var(--neon-cyan), var(--neon-magenta), transparent);
    animation: borderVertical 3s linear infinite;
  }

  @keyframes borderVertical {
    0% { top: -100%; }
    100% { top: 100%; }
  }

  .formulario h2 {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.5rem;
    color: var(--neon-cyan);
    text-align: center;
    margin-bottom: 30px;
    font-weight: 900;
    letter-spacing: 3px;
    text-shadow: 
      0 0 10px var(--neon-cyan),
      0 0 20px var(--neon-cyan),
      0 0 30px var(--neon-cyan);
  }

  form {
    display: flex;
    flex-direction: column;
  }

  label {
    font-weight: 600;
    color: #ccc;
    margin-top: 18px;
    font-size: 1.1rem;
    letter-spacing: 1px;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  input[type="tel"],
  select {
    padding: 12px 15px;
    border: 2px solid rgba(0, 255, 247, 0.3);
    border-radius: 10px;
    margin-top: 6px;
    font-size: 16px;
    transition: var(--transition);
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    font-family: 'Rajdhani', sans-serif;
  }

  input:focus,
  select:focus {
    border-color: var(--neon-cyan);
    outline: none;
    box-shadow: 0 0 20px rgba(0, 255, 247, 0.4);
    background: rgba(0, 0, 0, 0.7);
  }

  input.error {
    border-color: #ff6b6b;
    box-shadow: 0 0 10px rgba(255, 107, 107, 0.4);
  }

  input.success {
    border-color: var(--neon-green);
    box-shadow: 0 0 10px rgba(57, 255, 20, 0.4);
  }

  select option {
    background: var(--dark-secondary);
    color: #fff;
  }

  .telefono {
    display: flex;
    gap: 10px;
    align-items: center;
  }

  .telefono select {
    flex: 1;
  }

  .telefono input {
    flex: 2;
  }

  .checkbox {
    margin-top: 20px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .checkbox input[type="checkbox"] {
    margin-top: 5px;
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--neon-cyan);
  }

  .checkbox label {
    font-size: 15px;
    color: #ccc;
    margin-top: 0;
    cursor: pointer;
  }

  .politica {
    font-size: 14px;
    color: #999;
    margin-top: 15px;
    line-height: 1.6;
  }

  .politica a {
    color: var(--neon-magenta);
    text-decoration: none;
    font-weight: bold;
    transition: var(--transition);
  }

  .politica a:hover {
    text-decoration: underline;
    text-shadow: 0 0 10px var(--neon-magenta);
  }

  button {
    margin-top: 25px;
    background: transparent;
    color: var(--neon-magenta);
    padding: 14px;
    font-size: 18px;
    border: 3px solid var(--neon-magenta);
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
    transition: var(--transition);
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    overflow: hidden;
    font-family: 'Rajdhani', sans-serif;
  }

  button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: var(--neon-magenta);
    transition: left 0.4s;
    z-index: -1;
  }

  button:hover::before {
    left: 0;
  }

  button:hover {
    color: var(--dark-bg);
    box-shadow: 0 0 25px rgba(255, 0, 255, 0.6);
    transform: translateY(-2px);
  }

  #mensaje-exito {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(10px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
  }

  .modal {
    background: rgba(20, 20, 20, 0.95);
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 0 50px rgba(0, 255, 247, 0.5);
    text-align: center;
    border: 2px solid var(--neon-cyan);
    position: relative;
    animation: modalAppear 0.5s ease;
  }

  @keyframes modalAppear {
    from {
      opacity: 0;
      transform: scale(0.8);
    }
    to {
      opacity: 1;
      transform: scale(1);
    }
  }

  .modal p {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.8rem;
    color: var(--neon-cyan);
    margin-bottom: 30px;
    font-weight: 700;
    text-shadow: 0 0 15px var(--neon-cyan);
  }

  .modal button {
    background: transparent;
    color: var(--neon-cyan);
    padding: 12px 30px;
    border: 3px solid var(--neon-cyan);
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
  }

  .modal button:hover {
    background: var(--neon-cyan);
    color: var(--dark-bg);
    box-shadow: 0 0 25px rgba(0, 255, 247, 0.6);
  }

  .mensaje-error {
    color: #ff6b6b;
    font-weight: 600;
    margin-top: 20px;
    padding: 14px;
    background: rgba(220, 53, 69, 0.2);
    border: 2px solid #dc3545;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 0 20px rgba(220, 53, 69, 0.3);
    animation: shake 0.5s;
  }

  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
  }

  .error-hint {
    color: #ff6b6b;
    font-size: 0.9rem;
    margin-top: 5px;
    display: none;
  }

  .error-hint.show {
    display: block;
  }

  @media (max-width: 768px) {
    .container {
      flex-direction: column;
    }

    .imagen-lado {
      min-height: 200px;
      height: 200px;
    }

    .formulario {
      padding: 40px 20px;
      border-left: none;
      border-top: 2px solid var(--neon-cyan);
    }

    .formulario h2 {
      font-size: 1.8rem;
    }
  }
</style>
</head>

<body>
  <div class="container">
    <div class="imagen-lado"></div>
    <div class="formulario">
      <h2><i class="fas fa-user-plus"></i> CREA TU CUENTA</h2>
      <form method="POST" id="registroForm" novalidate>
        <label for="email"><i class="fas fa-envelope"></i> Correo electrónico*</label>
        <input type="email" id="email" name="email" required>
        <span class="error-hint" id="error-email"></span>

        <label for="password"><i class="fas fa-lock"></i> Contraseña* (mínimo 6 caracteres)</label>
        <input type="password" id="password" name="password" required minlength="6">
        <span class="error-hint" id="error-password"></span>

        <label for="nombre"><i class="fas fa-user"></i> Nombre*</label>
        <input type="text" id="nombre" name="nombre" required pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+">
        <span class="error-hint" id="error-nombre"></span>

        <label for="apellidos"><i class="fas fa-user-tag"></i> Apellidos*</label>
        <input type="text" id="apellidos" name="apellidos" required pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+">
        <span class="error-hint" id="error-apellidos"></span>

        <label for="telefono"><i class="fas fa-phone"></i> Teléfono*</label>
        <div class="telefono">
          <select name="prefijo" id="prefijo" required>
            <option value="+57">+57 - Colombia</option>
            <option value="+52">+52 - México</option>
            <option value="+1">+1 - USA</option>
            <option value="+34">+34 - España</option>
            <option value="+54">+54 - Argentina</option>
          </select>
          <input type="tel" id="telefono" name="telefono" required pattern="[0-9]{7,15}">
        </div>
        <span class="error-hint" id="error-telefono"></span>

        <div class="checkbox">
          <input type="checkbox" id="novedades" name="novedades">
          <label for="novedades">Quiero recibir novedades y promociones personalizadas de Glow Show Up</label>
        </div>

        <p class="politica">
          Al pulsar en Crear Cuenta confirmo que he leído y acepto los 
          <a href="#">Términos de Uso</a> y la 
          <a href="#">Política de Privacidad</a>.
        </p>

        <button type="submit"><i class="fas fa-rocket"></i> CREAR CUENTA</button>

        <?php if (!empty($mensaje)) : ?>
          <p class="mensaje-error"><i class="fas fa-exclamation-triangle"></i> <?php echo $mensaje; ?></p>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <div id="mensaje-exito">
    <div class="modal">
      <p><i class="fas fa-check-circle"></i> ¡Te has registrado con éxito!</p>
      <button onclick="cerrarModal()"><i class="fas fa-thumbs-up"></i> Aceptar</button>
    </div>
  </div>
  
  <script>
    const form = document.getElementById('registroForm');
    const inputs = {
      email: document.getElementById('email'),
      password: document.getElementById('password'),
      nombre: document.getElementById('nombre'),
      apellidos: document.getElementById('apellidos'),
      telefono: document.getElementById('telefono')
    };

    // Validación en tiempo real
    inputs.nombre.addEventListener('input', function(e) {
      const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
      const errorSpan = document.getElementById('error-nombre');
      
      if (!regex.test(this.value)) {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        errorSpan.textContent = 'Solo se permiten letras y espacios';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else if (this.value.length >= 2) {
        errorSpan.classList.remove('show');
        this.classList.remove('error');
        this.classList.add('success');
      } else {
        errorSpan.classList.remove('show');
        this.classList.remove('error', 'success');
      }
    });

    inputs.apellidos.addEventListener('input', function(e) {
      const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
      const errorSpan = document.getElementById('error-apellidos');
      
      if (!regex.test(this.value)) {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        errorSpan.textContent = 'Solo se permiten letras y espacios';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else if (this.value.length >= 2) {
        errorSpan.classList.remove('show');
        this.classList.remove('error');
        this.classList.add('success');
      } else {
        errorSpan.classList.remove('show');
        this.classList.remove('error', 'success');
      }
    });

    inputs.telefono.addEventListener('input', function(e) {
      const regex = /^[0-9]*$/;
      const errorSpan = document.getElementById('error-telefono');
      
      if (!regex.test(this.value)) {
        this.value = this.value.replace(/[^0-9]/g, '');
        errorSpan.textContent = 'Solo se permiten números';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else if (this.value.length >= 7 && this.value.length <= 15) {
        errorSpan.classList.remove('show');
        this.classList.remove('error');
        this.classList.add('success');
      } else if (this.value.length > 0) {
        errorSpan.textContent = 'Debe tener entre 7 y 15 dígitos';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else {
        errorSpan.classList.remove('show');
        this.classList.remove('error', 'success');
      }
    });

    inputs.email.addEventListener('input', function() {
      const errorSpan = document.getElementById('error-email');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (this.value && !emailRegex.test(this.value)) {
        errorSpan.textContent = 'Correo electrónico inválido';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else if (this.value) {
        errorSpan.classList.remove('show');
        this.classList.remove('error');
        this.classList.add('success');
      } else {
        errorSpan.classList.remove('show');
        this.classList.remove('error', 'success');
      }
    });

    inputs.password.addEventListener('input', function() {
      const errorSpan = document.getElementById('error-password');
      
      if (this.value.length > 0 && this.value.length < 6) {
        errorSpan.textContent = 'Mínimo 6 caracteres';
        errorSpan.classList.add('show');
        this.classList.add('error');
        this.classList.remove('success');
      } else if (this.value.length >= 6) {
        errorSpan.classList.remove('show');
        this.classList.remove('error');
        this.classList.add('success');
      } else {
        errorSpan.classList.remove('show');
        this.classList.remove('error', 'success');
      }
    });

    // Validación antes de enviar
    form.addEventListener('submit', function(e) {
      let hasErrors = false;

      // Validar todos los campos
      Object.keys(inputs).forEach(key => {
        if (!inputs[key].value) {
          hasErrors = true;
          inputs[key].classList.add('error');
        }
      });

      if (hasErrors) {
        e.preventDefault();
        alert('Por favor completa todos los campos correctamente');
      }
    });

    function cerrarModal() {
      document.getElementById("mensaje-exito").style.display = "none";
      window.location.href = "index.html";
    }
  </script>
</body>
</html>