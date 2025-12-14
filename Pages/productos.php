<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Productos | Glow Riders</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
      --shadow-neon: 0 0 30px rgba(0, 255, 247, 0.5);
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
      color: #fff;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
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

    /* NAVBAR */
    .navbar {
      background: rgba(10, 10, 10, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 2px solid var(--neon-cyan);
      padding: 20px 30px;
      box-shadow: 0 0 30px rgba(0, 255, 247, 0.3);
      position: relative;
      z-index: 100;
    }

    .navbar-brand {
      font-family: 'Orbitron', sans-serif;
      color: var(--neon-cyan);
      font-size: 1.8rem;
      font-weight: 900;
      letter-spacing: 3px;
      text-shadow: 
        0 0 10px var(--neon-cyan),
        0 0 20px var(--neon-cyan),
        0 0 30px var(--neon-cyan);
      animation: glow 2s ease-in-out infinite alternate;
    }

    @keyframes glow {
      from {
        text-shadow: 
          0 0 5px var(--neon-cyan),
          0 0 10px var(--neon-cyan),
          0 0 15px var(--neon-cyan);
      }
      to {
        text-shadow: 
          0 0 10px var(--neon-cyan),
          0 0 20px var(--neon-cyan),
          0 0 30px var(--neon-cyan),
          0 0 40px var(--neon-cyan);
      }
    }

    /* CONTAINER */
    .container {
      position: relative;
      z-index: 1;
      padding-top: 40px;
      padding-bottom: 60px;
    }

    /* TÍTULO */
    .titulo {
      text-align: center;
      font-family: 'Orbitron', sans-serif;
      font-size: 3rem;
      font-weight: 900;
      color: var(--neon-cyan);
      margin: 40px 0 50px 0;
      text-shadow: 
        0 0 10px var(--neon-cyan),
        0 0 20px var(--neon-cyan),
        0 0 30px var(--neon-cyan);
      letter-spacing: 4px;
      text-transform: uppercase;
    }

    /* TABLE CONTAINER */
    .table-container {
      background: rgba(20, 20, 20, 0.95);
      border: 2px solid var(--neon-cyan);
      border-radius: 15px;
      padding: 40px;
      box-shadow: 
        0 0 30px rgba(0, 255, 247, 0.3),
        inset 0 0 30px rgba(0, 255, 247, 0.05);
      position: relative;
      overflow: hidden;
    }

    .table-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--neon-cyan), var(--neon-magenta), transparent);
      animation: borderAnimation 3s linear infinite;
    }

    @keyframes borderAnimation {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    /* FORM STYLES */
    .form-control {
      background: rgba(0, 0, 0, 0.5);
      border: 2px solid rgba(0, 255, 247, 0.3);
      border-radius: 10px;
      color: #fff;
      padding: 12px 15px;
      transition: var(--transition);
      font-family: 'Rajdhani', sans-serif;
      font-size: 1rem;
      font-weight: 500;
    }

    .form-control:focus {
      background: rgba(0, 0, 0, 0.7);
      border-color: var(--neon-cyan);
      box-shadow: 0 0 20px rgba(0, 255, 247, 0.4);
      color: #fff;
      outline: none;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    /* BUTTONS */
    .btn-add {
      background: transparent;
      border: 3px solid var(--neon-cyan);
      color: var(--neon-cyan);
      font-weight: 700;
      font-size: 1.1rem;
      padding: 12px 30px;
      border-radius: 10px;
      text-transform: uppercase;
      letter-spacing: 2px;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      font-family: 'Rajdhani', sans-serif;
    }

    .btn-add::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: var(--neon-cyan);
      transition: left 0.4s;
      z-index: -1;
    }

    .btn-add:hover::before {
      left: 0;
    }

    .btn-add:hover {
      color: var(--dark-bg);
      box-shadow: 0 0 20px var(--neon-cyan);
      transform: translateY(-2px);
    }

    .btn-update {
      background: transparent;
      border: 2px solid #17a2b8;
      color: #17a2b8;
      font-weight: 600;
      padding: 8px 20px;
      border-radius: 8px;
      transition: var(--transition);
      font-family: 'Rajdhani', sans-serif;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn-update:hover {
      background: #17a2b8;
      color: #fff;
      box-shadow: 0 0 15px rgba(23, 162, 184, 0.6);
      transform: translateY(-2px);
    }

    .btn-delete {
      background: transparent;
      border: 2px solid #dc3545;
      color: #dc3545;
      font-weight: 600;
      padding: 8px 20px;
      border-radius: 8px;
      transition: var(--transition);
      font-family: 'Rajdhani', sans-serif;
      text-transform: uppercase;
      letter-spacing: 1px;
      text-decoration: none;
      display: inline-block;
    }

    .btn-delete:hover {
      background: #dc3545;
      color: #fff;
      box-shadow: 0 0 15px rgba(220, 53, 69, 0.6);
      transform: translateY(-2px);
    }

    /* TABLE */
    .table {
      color: #fff;
      margin-top: 40px;
      font-family: 'Rajdhani', sans-serif;
    }

    .table thead th {
      background: rgba(0, 255, 247, 0.1);
      border: none;
      border-bottom: 2px solid var(--neon-cyan);
      color: var(--neon-cyan);
      font-weight: 700;
      font-size: 1.1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 18px;
      text-shadow: 0 0 10px var(--neon-cyan);
    }

    .table tbody tr {
      border-bottom: 1px solid rgba(0, 255, 247, 0.2);
      transition: var(--transition);
    }

    .table tbody tr:hover {
      background: rgba(0, 255, 247, 0.05);
      box-shadow: 0 0 20px rgba(0, 255, 247, 0.1);
    }

    .table tbody td {
      padding: 15px;
      vertical-align: middle;
      border: none;
    }

    .table tbody td .form-control {
      font-size: 0.95rem;
      padding: 8px 12px;
    }

    /* MODAL */
    .modal-content {
      background: var(--dark-card);
      border: 2px solid var(--neon-magenta);
      border-radius: 15px;
      box-shadow: 0 0 40px rgba(255, 0, 255, 0.5);
    }

    .modal-header {
      background: rgba(220, 53, 69, 0.2);
      border-bottom: 2px solid #dc3545;
      color: #fff;
    }

    .modal-title {
      font-family: 'Orbitron', sans-serif;
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 0 10px rgba(220, 53, 69, 0.8);
    }

    .modal-body {
      color: #ccc;
      font-size: 1.1rem;
      padding: 30px;
      font-family: 'Rajdhani', sans-serif;
    }

    .modal-footer {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 20px;
    }

    .btn-secondary {
      background: transparent;
      border: 2px solid #6c757d;
      color: #6c757d;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn-secondary:hover {
      background: #6c757d;
      color: #fff;
      box-shadow: 0 0 15px rgba(108, 117, 125, 0.6);
    }

    .btn-danger {
      background: transparent;
      border: 2px solid #dc3545;
      color: #dc3545;
      font-family: 'Rajdhani', sans-serif;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn-danger:hover {
      background: #dc3545;
      color: #fff;
      box-shadow: 0 0 20px rgba(220, 53, 69, 0.8);
    }

    /* FLOATING ELEMENTS */
    .floating-element {
      position: fixed;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      opacity: 0.15;
      filter: blur(60px);
      pointer-events: none;
      z-index: 0;
    }

    .floating-element:nth-child(1) {
      top: 10%;
      left: 5%;
      background: var(--neon-cyan);
      animation: float1 8s ease-in-out infinite;
    }

    .floating-element:nth-child(2) {
      top: 50%;
      right: 10%;
      background: var(--neon-magenta);
      animation: float2 10s ease-in-out infinite;
    }

    .floating-element:nth-child(3) {
      bottom: 10%;
      left: 50%;
      background: var(--neon-green);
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

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .titulo {
        font-size: 2rem;
      }
      
      .table-container {
        padding: 20px;
      }
      
      .navbar-brand {
        font-size: 1.3rem;
      }
    }
  </style>
</head>
<body>
  <!-- FLOATING ELEMENTS -->
  <div class="floating-element"></div>
  <div class="floating-element"></div>
  <div class="floating-element"></div>

  <nav class="navbar">
    <span class="navbar-brand"><i class="fas fa-bolt"></i> GLOW RIDERS | GESTIÓN DE PRODUCTOS</span>
  </nav>

  <div class="container">
    <h1 class="titulo"><i class="fas fa-cogs"></i> MÓDULO DE GESTIÓN</h1>

    <div class="table-container">
      <form action="../services/agregar_producto.php" method="POST" class="row g-3 mb-4">
        <div class="col-md-3">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required>
        </div>
        <div class="col-md-2">
          <input type="number" name="precio" class="form-control" placeholder="Precio" required>
        </div>
        <div class="col-md-2">
          <input type="number" name="stock" class="form-control" placeholder="Stock" required>
        </div>
        <div class="col-md-3">
          <input type="number" name="precio_oferta" class="form-control" placeholder="Precio Oferta" required>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-add w-100"><i class="fas fa-plus-circle"></i> Agregar</button>
        </div>
      </form>

      <table class="table table-hover text-center">
        <thead>
          <tr>
            <th><i class="fas fa-tag"></i> Nombre</th>
            <th><i class="fas fa-dollar-sign"></i> Precio</th>
            <th><i class="fas fa-boxes"></i> Stock</th>
            <th><i class="fas fa-fire"></i> Precio Oferta</th>
            <th><i class="fas fa-tools"></i> Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
            include __DIR__ . '/../config/conexion.php';
            $query = "SELECT * FROM productos";
            $result = $conn->query($query);
            while($row = $result->fetch_assoc()) {
              echo "<tr>
                <form action='../services/actualizar_producto.php' method='POST'>
                  <input type='hidden' name='id' value='{$row['id']}'>
                  <td><input type='text' name='nombre' class='form-control' value='{$row['nombre']}'></td>
                  <td><input type='number' name='precio' class='form-control' value='{$row['precio']}'></td>
                  <td><input type='number' name='stock' class='form-control' value='{$row['stock']}'></td>
                  <td><input type='number' name='precio_oferta' class='form-control' value='{$row['precio_oferta']}'></td>
                  <td>
                    <button type='submit' class='btn-update'>
                      <i class='fas fa-save'></i> Actualizar
                    </button>

                  <td><input type='number' name='precio_oferta' class='form-control' value='{$row['precio_oferta']}'></td>
                  <td>
                    <button type='submit' class='btn btn-update btn-sm me-2'><i class='fas fa-sync-alt'></i> Actualizar</button>
                    <a href=\"#\" 
                       class=\"btn btn-delete btn-sm\"
                       data-bs-toggle=\"modal\"
                       data-bs-target=\"#confirmarEliminarModal\"
                       onclick=\"setEliminarId({$row['id']})\">
                      <i class='fas fa-trash-alt'></i> Eliminar
                    </a>
                  </td>
                </form>
              </tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL DE CONFIRMACIÓN -->
  <div class="modal fade" id="confirmarEliminarModal" tabindex="-1" aria-labelledby="confirmarEliminarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmarEliminarModalLabel"><i class="fas fa-exclamation-triangle"></i> ¿Estás seguro de que quieres eliminar este producto?</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          Esta acción eliminará el producto permanentemente. ¿Deseas continuar?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <a id="btnConfirmarEliminar" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> Eliminar</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function setEliminarId(id) {
      document.getElementById('btnConfirmarEliminar').href = '../services/eliminar_producto.php?id=' + id;
    }
  </script>
</body>
</html>