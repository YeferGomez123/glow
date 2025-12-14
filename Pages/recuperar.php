<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña - Glow Riders</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Rajdhani', sans-serif;
      background: var(--dark-bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }

    /* GRID BACKGROUND */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        linear-gradient(90deg, rgba(255, 0, 255, 0.03) 1px, transparent 1px),
        linear-gradient(rgba(255, 0, 255, 0.03) 1px, transparent 1px);
      background-size: 50px 50px;
      z-index: 0;
      pointer-events: none;
    }

    /* SCANLINES */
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

    /* FLOATING ELEMENTS */
    .floating-element {
      position: fixed;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      opacity: 0.2;
      filter: blur(80px);
      pointer-events: none;
      z-index: 0;
    }

    .floating-element:nth-child(1) {
      top: 15%;
      left: 15%;
      background: var(--neon-magenta);
      animation: float1 8s ease-in-out infinite;
    }

    .floating-element:nth-child(2) {
      top: 60%;
      right: 15%;
      background: var(--neon-cyan);
      animation: float2 10s ease-in-out infinite;
    }

    .floating-element:nth-child(3) {
      bottom: 15%;
      left: 45%;
      background: var(--neon-yellow);
      animation: float3 12s ease-in-out infinite;
    }

    @keyframes float1 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(30px, -30px) scale(1.2); }
    }

    @keyframes float2 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-40px, 40px) scale(1.3); }
    }

    @keyframes float3 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(20px, -20px) scale(1.1); }
    }

    /* CONTAINER */
    .container {
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(20px);
      border: 2px solid var(--neon-magenta);
      border-radius: 20px;
      width: 100%;
      max-width: 500px;
      padding: 50px 40px;
      box-shadow: 
        0 0 40px rgba(255, 0, 255, 0.4),
        inset 0 0 40px rgba(255, 0, 255, 0.05);
      position: relative;
      z-index: 1;
      animation: containerAppear 0.6s ease;
    }

    @keyframes containerAppear {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .container::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--neon-magenta), var(--neon-cyan), transparent);
      animation: borderAnimation 3s linear infinite;
    }

    @keyframes borderAnimation {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    h2 {
      font-family: 'Orbitron', sans-serif;
      font-size: 2.2rem;
      color: var(--neon-magenta);
      text-align: center;
      margin-bottom: 15px;
      font-weight: 900;
      letter-spacing: 3px;
      text-shadow: 
        0 0 10px var(--neon-magenta),
        0 0 20px var(--neon-magenta),
        0 0 30px var(--neon-magenta);
    }

    .subtitle {
      text-align: center;
      color: #999;
      margin-bottom: 40px;
      font-size: 1.1rem;
      line-height: 1.6;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      color: #ccc;
      margin-bottom: 10px;
      font-size: 1.1rem;
      letter-spacing: 1px;
    }

    input[type="email"],
    input[type="text"] {
      width: 100%;
      padding: 15px;
      border: 2px solid rgba(255, 0, 255, 0.3);
      border-radius: 10px;
      background: rgba(0, 0, 0, 0.5);
      color: #fff;
      font-size: 1rem;
      transition: var(--transition);
      font-family: 'Rajdhani', sans-serif;
      margin-bottom: 30px;
    }

    input[type="email"]:focus,
    input[type="text"]:focus {
      outline: none;
      border-color: var(--neon-magenta);
      box-shadow: 0 0 20px rgba(255, 0, 255, 0.4);
      background: rgba(0, 0, 0, 0.7);
    }

    input::placeholder {
      color: rgba(255, 255, 255, 0.4);
    }

    button {
      width: 100%;
      background: transparent;
      border: 3px solid var(--neon-magenta);
      color: var(--neon-magenta);
      padding: 15px;
      font-size: 1.2rem;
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

    .back-link {
      text-align: center;
      margin-top: 25px;
    }

    .back-link a {
      color: var(--neon-cyan);
      text-decoration: none;
      font-size: 1rem;
      font-weight: 600;
      transition: var(--transition);
      letter-spacing: 1px;
    }

    .back-link a:hover {
      text-shadow: 0 0 10px var(--neon-cyan);
      text-decoration: underline;
    }

    .icon-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .icon-container i {
      font-size: 4rem;
      color: var(--neon-magenta);
      text-shadow: 
        0 0 20px var(--neon-magenta),
        0 0 40px var(--neon-magenta);
      animation: iconPulse 2s ease-in-out infinite;
    }

    @keyframes iconPulse {
      0%, 100% {
        transform: scale(1);
        opacity: 0.8;
      }
      50% {
        transform: scale(1.1);
        opacity: 1;
      }
    }

    /* SUCCESS/ERROR MESSAGE */
    .message {
      display: none;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 25px;
      text-align: center;
      font-weight: 600;
      animation: messageAppear 0.5s ease;
    }

    @keyframes messageAppear {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .success-message {
      background: rgba(57, 255, 20, 0.1);
      border: 2px solid var(--neon-green);
      color: var(--neon-green);
      text-shadow: 0 0 10px var(--neon-green);
    }

    .error-message {
      background: rgba(255, 102, 0, 0.1);
      border: 2px solid #ff6600;
      color: #ff6600;
      text-shadow: 0 0 10px #ff6600;
    }

    .hidden {
      display: none;
    }

    #codigo-step,
    #nueva-password-step {
      display: none;
    }

    @media (max-width: 768px) {
      .container {
        padding: 40px 25px;
        margin: 20px 10px;
      }

      h2 {
        font-size: 1.8rem;
      }

      .icon-container i {
        font-size: 3rem;
      }
    }
  </style>
</head>
<body>
  <!-- FLOATING ELEMENTS -->
  <div class="floating-element"></div>
  <div class="floating-element"></div>
  <div class="floating-element"></div>

  <div class="container">
    <div class="icon-container">
      <i class="fas fa-key"></i>
    </div>
    
    <h2>RECUPERAR CONTRASEÑA</h2>
    
    <!-- MENSAJE DE ÉXITO/ERROR -->
    <div id="message" class="message"></div>

    <!-- PASO 1: INGRESAR EMAIL -->
    <div id="email-step">
      <p class="subtitle">
        Ingresa tu correo electrónico registrado y te enviaremos un código de verificación.
      </p>
      
      <form id="form-email">
        <label for="email">
          <i class="fas fa-envelope"></i> Correo electrónico:
        </label>
        <input type="email" name="email" id="email" placeholder="ejemplo@correo.com" required>
        
        <button type="submit">
          <i class="fas fa-paper-plane"></i> ENVIAR CÓDIGO
        </button>
      </form>
    </div>

    <!-- PASO 2: INGRESAR CÓDIGO -->
    <div id="codigo-step">
      <p class="subtitle">
        Ingresa el código de 6 dígitos que te enviamos al correo.
      </p>
      
      <form id="form-codigo">
        <label for="codigo">
          <i class="fas fa-shield-alt"></i> Código de verificación:
        </label>
        <input type="text" name="codigo" id="codigo" placeholder="123456" maxlength="6" required>
        
        <button type="submit">
          <i class="fas fa-check"></i> VERIFICAR CÓDIGO
        </button>
      </form>
    </div>

    <!-- PASO 3: NUEVA CONTRASEÑA -->
    <div id="nueva-password-step">
      <p class="subtitle">
        Ingresa tu nueva contraseña.
      </p>
      
      <form id="form-nueva-password">
        <label for="nueva-password">
          <i class="fas fa-lock"></i> Nueva contraseña:
        </label>
        <input type="text" name="nueva-password" id="nueva-password" placeholder="Mínimo 6 caracteres" required>
        
        <button type="submit">
          <i class="fas fa-save"></i> CAMBIAR CONTRASEÑA
        </button>
      </form>
    </div>

    <div class="back-link">
      <a href="login.php">
        <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
      </a>
    </div>
  </div>

  <script>
    // Variables globales
    let codigoGenerado = '';
    let emailUsuario = '';

    // Función para mostrar mensajes
    function showMessage(text, type) {
      const messageDiv = document.getElementById('message');
      messageDiv.textContent = text;
      messageDiv.className = `message ${type}-message`;
      messageDiv.style.display = 'block';
      
      setTimeout(() => {
        messageDiv.style.display = 'none';
      }, 4000);
    }

    // PASO 1: Enviar código al email
    document.getElementById('form-email').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const email = document.getElementById('email').value;
      emailUsuario = email;
      
      // Generar código aleatorio de 6 dígitos
      codigoGenerado = Math.floor(100000 + Math.random() * 900000).toString();
      
      // Simular envío (en la vida real, esto iría al backend)
      console.log('Código generado:', codigoGenerado);
      console.log('Email:', email);
      
      // Cambiar botón a "Enviando..."
      const button = this.querySelector('button');
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ENVIANDO...';
      button.disabled = true;
      
      setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        
        // Mostrar mensaje de éxito
        showMessage(`✅ Código enviado a ${email}. Revisa tu correo.`, 'success');
        
        // Cambiar al paso 2
        document.getElementById('email-step').style.display = 'none';
        document.getElementById('codigo-step').style.display = 'block';
        
        // Para demo: mostrar el código en consola
        alert(`DEMO: Tu código es ${codigoGenerado}`);
      }, 2000);
    });

    // PASO 2: Verificar código
    document.getElementById('form-codigo').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const codigoIngresado = document.getElementById('codigo').value;
      
      const button = this.querySelector('button');
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> VERIFICANDO...';
      button.disabled = true;
      
      setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        
        if (codigoIngresado === codigoGenerado) {
          // Código correcto
          showMessage('✅ Código verificado correctamente', 'success');
          
          // Cambiar al paso 3
          document.getElementById('codigo-step').style.display = 'none';
          document.getElementById('nueva-password-step').style.display = 'block';
        } else {
          // Código incorrecto
          showMessage('❌ Código incorrecto. Inténtalo de nuevo.', 'error');
          document.getElementById('codigo').value = '';
        }
      }, 1500);
    });

    // PASO 3: Cambiar contraseña
    document.getElementById('form-nueva-password').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const nuevaPassword = document.getElementById('nueva-password').value;
      
      if (nuevaPassword.length < 6) {
        showMessage('❌ La contraseña debe tener al menos 6 caracteres', 'error');
        return;
      }
      
      const button = this.querySelector('button');
      const originalText = button.innerHTML;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> GUARDANDO...';
      button.disabled = true;
      
      setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
        
        // Guardar en localStorage (simulado)
        console.log('Nueva contraseña guardada para:', emailUsuario);
        console.log('Nueva contraseña:', nuevaPassword);
        
        showMessage('✅ Contraseña cambiada con éxito. Redirigiendo...', 'success');
        
        // Redirigir al login después de 2 segundos
        setTimeout(() => {
          window.location.href = 'login.php';
        }, 2000);
      }, 1500);
    });

    // Permitir solo números en el campo de código
    document.getElementById('codigo').addEventListener('input', function(e) {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
  </script>
</body>
</html>