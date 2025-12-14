<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos | Glow Show Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /*existing CSS for the admin panel  */
        body { background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.8)), url('imagenes/fondoproducto.png') no-repeat center center fixed; /* ... */ }
        .navbar { /* ... */ }
        /* ... etc ... */
    </style>
</head>
<body>
    <nav class="navbar">
        <span class="navbar-brand">🌟 Glow Show Up | Gestión de Productos</span>
    </nav>

    <div class="container">
        <h1 class="titulo">Módulo de Gestión</h1>
        <div class="table-container">
            <form action="index.php?route=adminAgregarProducto" method="POST" class="row g-3 mb-4">
                <div class="col-md-4"><input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required></div>
                <div class="col-md-3"><input type="number" name="precio" class="form-control" placeholder="Precio" step="0.01" required></div>
                <div class="col-md-3"><input type="number" name="stock" class="form-control" placeholder="Stock" required></div>
                <div class="col-md-2"><button type="submit" class="btn btn-add w-100">Agregar</button></div>
            </form>

            <table class="table table-dark table-hover text-center">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <form action="index.php?route=adminActualizarProducto" method="POST">
                                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                <td><input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($producto['nombre']); ?>"></td>
                                <td><input type="number" name="precio" class="form-control" value="<?php echo $producto['precio']; ?>" step="0.01"></td>
                                <td><input type="number" name="stock" class="form-control" value="<?php echo $producto['stock']; ?>"></td>
                                <td>
                                    <button type="submit" class="btn btn-update btn-sm">Actualizar</button>
                                    <a href="#" class="btn btn-delete btn-sm" data-bs-toggle="modal" data-bs-target="#confirmarEliminarModal" onclick="setEliminarId(<?php echo $producto['id']; ?>)">Eliminar</a>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="modal fade" id="confirmarEliminarModal">...</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setEliminarId(id) {
            // JavaScript points to the new MVC route (this is correct)
            document.getElementById('btnConfirmarEliminar').href = 'index.php?route=adminEliminarProducto&id=' + id;
        }
    </script>
</body>
</html>