<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// =======================================
// CONEXIÓN A LA BASE DE DATOS
// =======================================
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prueba";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// =======================================
// PROCESAR ACTUALIZACIÓN
// =======================================
$message = "";
$updated = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $imagen_url = $_POST['imagen_url'] ?? '';
    $talla = $_POST['talla'] ?? '';

    // Usar prepared statement para evitar SQL injection
    $stmt = $conn->prepare("UPDATE catalogo_principal 
                           SET nombre = ?, 
                               precio = ?, 
                               stock = ?, 
                               imagen_url = ?, 
                               talla = ? 
                           WHERE id_producto = ?");
    
    $stmt->bind_param("sdissi", $nombre, $precio, $stock, $imagen_url, $talla, $id);
    
    if ($stmt->execute()) {
        $message = "✅ Producto actualizado correctamente";
        $updated = true;
    } else {
        $message = "❌ Error al actualizar: " . $stmt->error;
        $updated = false;
    }
    
    $stmt->close();
}

// =======================================
// OBTENER DATOS DEL PRODUCTO
// =======================================
$row = null;
if (isset($_GET['id']) || isset($_POST['id'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : $_POST['id'];
    
    $stmt = $conn->prepare("SELECT * FROM catalogo_principal WHERE id_producto = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        $message = "❌ Producto no encontrado";
    }
    
    $stmt->close();
}

$conn->close();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Actualizar Producto — Glow Riders</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root{
      --neon-cyan: #00fff7;
      --neon-magenta: #ff00ff;
      --neon-green: #39ff14;
      --neon-orange: #ff6600;
      --bg: #0a0a0a;
      --card: #141414;
      --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Rajdhani', sans-serif;
      background: var(--bg);
      color: #fff;
      min-height: 100vh;
      padding: 40px 20px;
      position: relative;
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
        linear-gradient(90deg, rgba(0, 255, 247, 0.03) 1px, transparent 1px),
        linear-gradient(rgba(0, 255, 247, 0.03) 1px, transparent 1px);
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

    .container {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 10;
    }

    .card {
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(20px);
      border: 3px solid var(--neon-cyan);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 
        0 0 40px rgba(0, 255, 247, 0.3),
        inset 0 0 40px rgba(0, 255, 247, 0.05);
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta), var(--neon-green), var(--neon-cyan));
      background-size: 200% 100%;
      animation: borderFlow 3s linear infinite;
    }

    @keyframes borderFlow {
      0% { background-position: 0% 0%; }
      100% { background-position: 200% 0%; }
    }

    header {
      text-align: center;
      margin-bottom: 40px;
    }

    h1 {
      font-family: 'Orbitron', sans-serif;
      font-size: 2.5rem;
      font-weight: 900;
      color: var(--neon-cyan);
      text-shadow: 
        0 0 10px var(--neon-cyan),
        0 0 20px var(--neon-cyan),
        0 0 30px var(--neon-cyan);
      margin-bottom: 10px;
      letter-spacing: 3px;
      animation: glowPulse 3s ease-in-out infinite;
    }

    @keyframes glowPulse {
      0%, 100% {
        text-shadow: 
          0 0 10px var(--neon-cyan),
          0 0 20px var(--neon-cyan);
      }
      50% {
        text-shadow: 
          0 0 20px var(--neon-cyan),
          0 0 40px var(--neon-cyan),
          0 0 60px var(--neon-cyan);
      }
    }

    .subtitle {
      color: #999;
      font-size: 1.2rem;
    }

    /* MENSAJE */
    .message {
      padding: 20px 30px;
      border-radius: 15px;
      margin-bottom: 30px;
      font-weight: 700;
      font-size: 1.1rem;
      text-align: center;
      animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .message.success {
      background: rgba(57, 255, 20, 0.1);
      border: 2px solid var(--neon-green);
      color: var(--neon-green);
      text-shadow: 0 0 10px var(--neon-green);
    }

    .message.error {
      background: rgba(255, 102, 0, 0.1);
      border: 2px solid var(--neon-orange);
      color: var(--neon-orange);
      text-shadow: 0 0 10px var(--neon-orange);
    }

    /* FORM */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      margin-bottom: 30px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .form-group.full {
      grid-column: 1 / -1;
    }

    label {
      font-weight: 700;
      color: var(--neon-cyan);
      font-size: 1.1rem;
      letter-spacing: 1px;
      text-shadow: 0 0 10px rgba(0, 255, 247, 0.3);
    }

    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 15px;
      background: rgba(0, 0, 0, 0.6);
      border: 2px solid rgba(0, 255, 247, 0.3);
      border-radius: 10px;
      color: #fff;
      font-family: 'Rajdhani', sans-serif;
      font-size: 1rem;
      font-weight: 600;
      transition: var(--transition);
    }

    input:focus,
    textarea:focus {
      outline: none;
      border-color: var(--neon-cyan);
      box-shadow: 0 0 25px rgba(0, 255, 247, 0.4);
      background: rgba(0, 0, 0, 0.8);
    }

    textarea {
      min-height: 120px;
      resize: vertical;
    }

    /* IMAGE PREVIEW */
    .image-preview {
      width: 100%;
      height: 300px;
      border: 2px solid var(--neon-magenta);
      border-radius: 15px;
      overflow: hidden;
      background: rgba(0, 0, 0, 0.6);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .image-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .no-image {
      color: #666;
      font-size: 1.2rem;
      text-align: center;
    }

    /* BUTTONS */
    .button-group {
      display: flex;
      gap: 20px;
      justify-content: center;
      margin-top: 40px;
    }

    .btn {
      padding: 18px 40px;
      border: 3px solid;
      border-radius: 15px;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 800;
      font-size: 1.1rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      transition: left 0.5s;
      z-index: -1;
    }

    .btn:hover::before {
      left: 0;
    }

    .btn-primary {
      background: transparent;
      border-color: var(--neon-cyan);
      color: var(--neon-cyan);
      text-shadow: 0 0 10px var(--neon-cyan);
    }

    .btn-primary::before {
      background: var(--neon-cyan);
    }

    .btn-primary:hover {
      color: var(--bg);
      text-shadow: none;
      box-shadow: 0 0 30px var(--neon-cyan);
    }

    .btn-secondary {
      background: transparent;
      border-color: #6c757d;
      color: #6c757d;
    }

    .btn-secondary::before {
      background: #6c757d;
    }

    .btn-secondary:hover {
      color: #fff;
      box-shadow: 0 0 20px rgba(108, 117, 125, 0.6);
    }

    .btn-danger {
      background: transparent;
      border-color: var(--neon-orange);
      color: var(--neon-orange);
      text-shadow: 0 0 10px var(--neon-orange);
    }

    .btn-danger::before {
      background: var(--neon-orange);
    }

    .btn-danger:hover {
      color: var(--bg);
      text-shadow: none;
      box-shadow: 0 0 30px var(--neon-orange);
    }

    /* PRODUCT INFO */
    .product-info {
      background: rgba(0, 0, 0, 0.3);
      padding: 20px;
      border-radius: 15px;
      border: 1px solid rgba(0, 255, 247, 0.2);
      margin-bottom: 30px;
    }

    .info-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }

    .info-item:last-child {
      border-bottom: none;
    }

    .info-label {
      color: #999;
      font-weight: 600;
    }

    .info-value {
      color: var(--neon-cyan);
      font-weight: 700;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }

      h1 {
        font-size: 2rem;
      }

      .button-group {
        flex-direction: column;
      }

      .btn {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <header>
        <h1><i class="fas fa-edit"></i> ACTUALIZAR PRODUCTO</h1>
        <p class="subtitle">Panel de administración • Glow Riders</p>
      </header>

      <?php if($message): ?>
        <div class="message <?php echo $updated ? 'success' : 'error'; ?>">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <?php if($row): ?>
        
        <!-- INFORMACIÓN ACTUAL -->
        <div class="product-info">
          <h3 style="color: var(--neon-magenta); margin-bottom: 15px; text-shadow: 0 0 10px var(--neon-magenta);">
            <i class="fas fa-info-circle"></i> INFORMACIÓN ACTUAL
          </h3>
          <div class="info-item">
            <span class="info-label">ID Producto:</span>
            <span class="info-value">#<?php echo htmlspecialchars($row['id_producto']); ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">Nombre:</span>
            <span class="info-value"><?php echo htmlspecialchars($row['nombre']); ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">Precio:</span>
            <span class="info-value">$<?php echo number_format($row['precio'], 0, ',', '.'); ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">Stock:</span>
            <span class="info-value"><?php echo htmlspecialchars($row['stock']); ?> unidades</span>
          </div>
        </div>

        <!-- FORMULARIO DE ACTUALIZACIÓN -->
        <form method="POST" action="?id=<?php echo $row['id_producto']; ?>">


          <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id_producto']); ?>">
          
          <div class="form-grid">
            <div class="form-group">
              <label for="nombre"><i class="fas fa-tag"></i> Nombre del Producto</label>
              <input type="text" 
                     id="nombre" 
                     name="nombre" 
                     value="<?php echo htmlspecialchars($row['nombre']); ?>" 
                     required>
            </div>

            <div class="form-group">
              <label for="precio"><i class="fas fa-dollar-sign"></i> Precio</label>
              <input type="number" 
                     id="precio" 
                     name="precio" 
                     value="<?php echo htmlspecialchars($row['precio']); ?>" 
                     step="0.01" 
                     required>
            </div>

            <div class="form-group">
              <label for="stock"><i class="fas fa-boxes"></i> Stock</label>
              <input type="number" 
                     id="stock" 
                     name="stock" 
                     value="<?php echo htmlspecialchars($row['stock']); ?>" 
                     required>
            </div>

            <div class="form-group">
              <label for="talla"><i class="fas fa-ruler"></i> Talla</label>
              <input type="text" 
                     id="talla" 
                     name="talla" 
                     value="<?php echo htmlspecialchars($row['talla']); ?>" 
                     placeholder="S, M, L, XL">
            </div>

            <div class="form-group full">
              <label for="imagen_url"><i class="fas fa-image"></i> URL de la Imagen</label>
              <input type="text" 
                     id="imagen_url" 
                     name="imagen_url" 
                     value="<?php echo htmlspecialchars($row['imagen_url']); ?>" 
                     placeholder="https://ejemplo.com/imagen.jpg">
            </div>

            <div class="form-group full">
              <label><i class="fas fa-eye"></i> Vista Previa de Imagen</label>
              <div class="image-preview">
                <?php if(!empty($row['imagen_url'])): ?>
                  <img src="<?php echo htmlspecialchars($row['imagen_url']); ?>" 
                       alt="<?php echo htmlspecialchars($row['nombre']); ?>"
                       id="preview-image">
                <?php else: ?>
                  <div class="no-image" id="no-image-text">
                    <i class="fas fa-image" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
                    No hay imagen
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="button-group">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i> GUARDAR CAMBIOS
            </button>
            
            <a href="../Pages/dashboard.php" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> CANCELAR
            </a>
            
            <a href="eliminar_producto.php?id=<?php echo htmlspecialchars($row['id_producto']); ?>" 
               class="btn btn-danger" 
               onclick="return confirm('¿Estás seguro de eliminar este producto?');">
              <i class="fas fa-trash"></i> ELIMINAR
            </a>
          </div>
        </form>

      <?php else: ?>
        <div class="message error">
          <i class="fas fa-exclamation-triangle"></i> No se encontró el producto
        </div>
        <div class="button-group">
          <a href="../Pages/dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> VOLVER AL DASHBOARD
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Preview de imagen en tiempo real
    document.getElementById('imagen_url')?.addEventListener('input', function() {
      const url = this.value;
      const previewContainer = document.querySelector('.image-preview');
      
      if (url) {
        previewContainer.innerHTML = `<img src="${url}" alt="Preview" id="preview-image" onerror="handleImageError()">`;
      } else {
        previewContainer.innerHTML = `
          <div class="no-image">
            <i class="fas fa-image" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
            No hay imagen
          </div>
        `;
      }
    });

    function handleImageError() {
      const previewContainer = document.querySelector('.image-preview');
      previewContainer.innerHTML = `
        <div class="no-image">
          <i class="fas fa-exclamation-triangle" style="font-size: 3rem; display: block; margin-bottom: 10px; color: var(--neon-orange);"></i>
          Error al cargar imagen
        </div>
      `;
    }

    // Confirmación antes de salir si hay cambios
    let formChanged = false;
    document.querySelectorAll('input, textarea').forEach(input => {
      input.addEventListener('change', () => {
        formChanged = true;
      });
    });

    window.addEventListener('beforeunload', (e) => {
      if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
      }
    });

    document.querySelector('form').addEventListener('submit', () => {
      formChanged = false;
    });
  </script>
</body>
</html>