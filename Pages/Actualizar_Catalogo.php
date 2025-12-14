<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Catálogo | Glow Riders</title>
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

    /* NAVBAR */
    .navbar {
      background: rgba(10, 10, 10, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 2px solid var(--neon-magenta);
      padding: 20px 30px;
      box-shadow: 0 0 30px rgba(255, 0, 255, 0.3);
      position: relative;
      z-index: 100;
    }

    .navbar-brand {
      font-family: 'Orbitron', sans-serif;
      color: var(--neon-magenta);
      font-size: 1.8rem;
      font-weight: 900;
      letter-spacing: 3px;
      text-shadow: 
        0 0 10px var(--neon-magenta),
        0 0 20px var(--neon-magenta),
        0 0 30px var(--neon-magenta);
      animation: glowMagenta 2s ease-in-out infinite alternate;
    }

    @keyframes glowMagenta {
      from {
        text-shadow: 
          0 0 5px var(--neon-magenta),
          0 0 10px var(--neon-magenta),
          0 0 15px var(--neon-magenta);
      }
      to {
        text-shadow: 
          0 0 10px var(--neon-magenta),
          0 0 20px var(--neon-magenta),
          0 0 30px var(--neon-magenta),
          0 0 40px var(--neon-magenta);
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
      color: var(--neon-magenta);
      margin: 40px 0 50px 0;
      text-shadow: 
        0 0 10px var(--neon-magenta),
        0 0 20px var(--neon-magenta),
        0 0 30px var(--neon-magenta);
      letter-spacing: 4px;
      text-transform: uppercase;
    }

    /* TABLE CONTAINER */
    .table-container {
      background: rgba(20, 20, 20, 0.95);
      border: 2px solid var(--neon-magenta);
      border-radius: 15px;
      padding: 40px;
      box-shadow: 
        0 0 30px rgba(255, 0, 255, 0.3),
        inset 0 0 30px rgba(255, 0, 255, 0.05);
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
      background: linear-gradient(90deg, transparent, var(--neon-magenta), var(--neon-cyan), transparent);
      animation: borderAnimation 3s linear infinite;
    }

    @keyframes borderAnimation {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    /* FORM STYLES */
    .form-control {
      background: rgba(0, 0, 0, 0.5);
      border: 2px solid rgba(255, 0, 255, 0.3);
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
      border-color: var(--neon-magenta);
      box-shadow: 0 0 20px rgba(255, 0, 255, 0.4);
      color: #fff;
      outline: none;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    /* BUTTONS */
    .btn-add {
      background: transparent;
      border: 3px solid var(--neon-magenta);
      color: var(--neon-magenta);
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
      background: var(--neon-magenta);
      transition: left 0.4s;
      z-index: -1;
    }

    .btn-add:hover::before {
      left: 0;
    }

    .btn-add:hover {
      color: var(--dark-bg);
      box-shadow: 0 0 20px var(--neon-magenta);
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
      background: rgba(255, 0, 255, 0.1);
      border: none;
      border-bottom: 2px solid var(--neon-magenta);
      color: var(--neon-magenta);
      font-weight: 700;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 18px 10px;
      text-shadow: 0 0 10px var(--neon-magenta);
    }

    .table tbody tr {
      border-bottom: 1px solid rgba(255, 0, 255, 0.2);
      transition: var(--transition);
    }

    .table tbody tr:hover {
      background: rgba(255, 0, 255, 0.05);
      box-shadow: 0 0 20px rgba(255, 0, 255, 0.1);
    }

    .table tbody td {
      padding: 12px 8px;
      vertical-align: middle;
      border: none;
    }

    .table tbody td .form-control {
      font-size: 0.9rem;
      padding: 8px 10px;
    }

    /* MODAL */
    .modal-content {
      background: var(--dark-card);
      border: 2px solid var(--neon-cyan);
      border-radius: 15px;
      box-shadow: 0 0 40px rgba(0, 255, 247, 0.5);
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
      font-size: 1.1rem;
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
      right: 5%;
      background: var(--neon-magenta);
      animation: float1 8s ease-in-out infinite;
    }

    .floating-element:nth-child(2) {
      top: 50%;
      left: 10%;
      background: var(--neon-cyan);
      animation: float2 10s ease-in-out infinite;
    }

    .floating-element:nth-child(3) {
      bottom: 10%;
      right: 50%;
      background: var(--neon-yellow);
      animation: float3 12s ease-in-out infinite;
    }

    @keyframes float1 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-30px, 30px) scale(1.2); }
    }

    @keyframes float2 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(40px, -40px) scale(1.3); }
    }

    @keyframes float3 {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-20px, 20px) scale(1.1); }
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
      .table {
        font-size: 0.85rem;
      }
      
      .table thead th {
        font-size: 0.85rem;
        padding: 12px 6px;
      }
      
      .table tbody td {
        padding: 8px 4px;
      }
      
      .btn-update, .btn-delete {
        padding: 6px 12px;
        font-size: 0.85rem;
      }
    }

    @media (max-width: 768px) {
      .titulo {
        font-size: 2rem;
      }
      
      .table-container {
        padding: 20px;
        overflow-x: auto;
      }
      
      .navbar-brand {
        font-size: 1.3rem;
      }

      .table {
        font-size: 0.75rem;
      }
    }
  </style>
</head>
<body>
  <!-- Tres elementos flotantes decorativos en el fondo -->
  <div class="floating-element"></div>
  <div class="floating-element"></div>
  <div class="floating-element"></div>

  <!-- Barra de navegación superior -->
  <nav class="navbar">
    <!-- Título del módulo -->
    <span class="navbar-brand"> Glow Riders | Gestión de Catalogo</span>
  </nav>

  <div class="container">
    <!-- Título principal del panel -->
    <h1 class="titulo">Módulo de Gestión</h1>

    <div class="table-container">

      <!-- FORMULARIO PARA AGREGAR PRODUCTOS AL CATÁLOGO -->
      <!-- Se envía al servicio agregar_catalogo.php mediante POST -->
      <form action="../services/agregar_catalogo.php" method="POST" class="row g-3 mb-4">

        <!-- Campo: Nombre del producto -->
        <div class="col-md-3">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required>
        </div>

        <!-- Campo: Precio -->
        <div class="col-md-3">
          <input type="number" name="precio" class="form-control" placeholder="Precio" required>
        </div>

        <!-- Campo: Stock -->
        <div class="col-md-3">
          <input type="number" name="stock" class="form-control" placeholder="Stock" required>
        </div>

        <!-- Campo: Color -->
        <div class="col-md-3">
          <input type="text" name="color" class="form-control" placeholder="Color" required>
        </div>

        <!-- Campo: Talla -->
        <div class="col-md-3">
          <input type="text" name="talla" class="form-control" placeholder="Talla (Ej: S, M, L)" required>
        </div>

        <!-- Campo: URL de Imagen -->
        <div class="col-md-6">
          <input type="url" name="imagen_url" class="form-control" placeholder="URL de la Imagen" required>
        </div>

        <!-- Botón para agregar producto -->
        <div class="col-md-3 offset-md-9">
          <button type="submit" class="btn btn-add w-100">Agregar</button>
        </div>

      </form>

      <!-- TABLA DE PRODUCTOS EXISTENTES EN EL CATÁLOGO -->
      <table class="table table-dark table-hover text-center">
        <thead>
          <tr>
            <!-- Encabezados de la tabla -->
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Color</th>
            <th>Talla</th>
            <th>Imagen URL</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>

          <?php
            // Se incluye la conexión a la base de datos
            include __DIR__ . '/../config/conexion.php';

            // Consulta para traer todo el catálogo
            $query = "SELECT * FROM catalogo_principal";
            $result = $conn->query($query);

            // Se recorre cada fila (cada producto)
            while($row = $result->fetch_assoc()) {

              // Se imprime una fila con un formulario interno para actualizar datos
              echo "<tr>
                <form action='../services/actualizar_catalogo.php' method='POST'>

                  <!-- Campo oculto con el ID del producto -->
                  <input type='hidden' name='id_producto' value='{$row['id_producto']}'>

                  <!-- Campo editable: nombre -->
                  <td><input type='text' name='nombre' class='form-control' value='{$row['nombre']}'></td>

                  <!-- Campo editable: precio -->
                  <td><input type='number' name='precio' class='form-control' value='{$row['precio']}'></td>

                  <!-- Campo editable: stock -->
                  <td><input type='number' name='stock' class='form-control' value='{$row['stock']}'></td>

                  <!-- Campo editable: color -->
                  <td><input type='text' name='color' class='form-control' value='{$row['color']}'></td>

                  <!-- Campo editable: talla -->
                  <td><input type='text' name='talla' class='form-control' value='{$row['talla']}'></td>

                  <!-- Campo editable: imagen (AQUÍ EL NAME ESTÁ DUPLICADO COMO 'color', PERO SE RESPETA) -->
                  <td><input type='text' name='color' class='form-control' value='{$row['imagen_url']}'></td>

                  <td>
                    <!-- Botón para actualizar -->
                    <button type='submit' class='btn btn-update btn-sm'>Actualizar</button>

                    <!-- Botón que abre la ventana modal para eliminar -->
                    <a href=\"#\" 
                       class=\"btn btn-delete btn-sm\"
                       data-bs-toggle=\"modal\"
                       data-bs-target=\"#confirmarEliminarModal\"
                       onclick=\"setEliminarId({$row['id_producto']})\">
                      Eliminar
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

  <!-- MODAL Bootstrap PARA CONFIRMAR ELIMINACIÓN -->
  <div class="modal fade" id="confirmarEliminarModal" tabindex="-1" aria-labelledby="confirmarEliminarModalLabel" aria-hidden="true">
    <div class="modal-dialog">

      <div class="modal-content">

        <!-- Encabezado del modal -->
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="confirmarEliminarModalLabel">¿Estás seguro de que quieres eliminar este producto?</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <!-- Cuerpo del modal -->
        <div class="modal-body">
          Esta acción eliminará el producto. ¿Deseas continuar?
        </div>

        <!-- Pie del modal con botones -->
        <div class="modal-footer">
          <!-- Botón cerrar -->
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

          <!-- Botón eliminar que se ajusta dinámicamente desde JS -->
          <a id="btnConfirmarEliminar" href="#" class="btn btn-danger">Eliminar</a>
        </div>

      </div>
    </div>
  </div>

  <!-- Carga del JS de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Función JS que coloca en el botón del modal el enlace correcto para eliminar
    function setEliminarId(id_producto) {
      // Se recibe el ID del producto
      // Se inserta en la URL del archivo eliminar_catalogo.php
      document.getElementById('btnConfirmarEliminar').href = '../services/eliminar_catalogo.php?id_producto=' + id_producto;
    }
  </script>

</body>
</html>
