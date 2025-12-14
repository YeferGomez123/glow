<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prueba";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener todos los usuarios
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>

    <style>
        body {
            background: #05060a;
            color: #e5e5e5;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            font-size: 32px;
            text-shadow: 0 0 12px #0ff;
            margin-bottom: 20px;
            color: #0ff;
        }

        .back-btn {
            display: inline-block;
            margin: 20px;
            padding: 12px 20px;
            color: #0ff;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #0ff;
            border-radius: 8px;
            transition: 0.3s;
            box-shadow: 0 0 10px #0ff;
        }

        .back-btn:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 18px #0ff;
        }

        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #0b0d12;
            box-shadow: 0 0 15px #0ff;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #0e7373;
            padding: 14px;
            font-size: 16px;
            color: #fff;
            text-shadow: 0 0 6px #000;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #1a1f29;
            color: #dcdcdc;
        }

        tr:hover {
            background: #111722;
            transition: 0.3s;
        }

        .no-users {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #bbb;
        }
    </style>
</head>

<body>

<a href="/glow/Pages/dashboard.php" class="back-btn">⬅ Volver al Dashboard</a>

<h1>Usuarios Registrados</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Teléfono</th>
        <th>Novedades</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['apellidos']}</td>
                <td>{$row['email']}</td>
                <td>{$row['rol']}</td>
                <td>{$row['telefono']}</td>
                <td>{$row['novedades']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='no-users'>No hay usuarios registrados</td></tr>";
    }
    ?>
</table>

</body>
</html>

<?php
$conn->close();
?>
