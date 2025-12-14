<?php
// Conexion
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prueba";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Error: " . $conn->connect_error); }

$sql = "SELECT * FROM pagos ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial de Pagos</title>

<style>
    body {
        background: #0a0a0a;
        color: #fff;
        font-family: Arial, Helvetica, sans-serif;
    }

    h1 {
        text-align: center;
        font-size: 30px;
        margin-top: 20px;
        text-shadow: 0 0 10px #0ff;
    }

    .search-box {
        width: 80%;
        margin: 20px auto;
        text-align: center;
    }

    .search-box input {
        width: 60%;
        padding: 10px;
        border-radius: 6px;
        border: none;
        outline: none;
        font-size: 16px;
    }

    table {
        width: 95%;
        margin: 25px auto;
        border-collapse: collapse;
        background: #111;
        box-shadow: 0 0 20px #0ff;
    }

    th {
        background: #099;
        padding: 12px;
        font-size: 16px;
        text-transform: uppercase;
    }

    td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #333;
    }

    tr:hover { background: #222; }

    .btn {
        padding: 7px 12px;
        border-radius: 5px;
        color: #000;
        font-weight: bold;
        text-decoration: none;
        margin: 3px;
        display: inline-block;
    }

    .btn-detalles { background: #0ff; }
    .btn-eliminar { background: #f00; color: #fff; }

    .btn-regresar {
        display: block;
        width: 180px;
        margin: 25px auto;
        padding: 12px;
        text-align: center;
        background: #099;
        color: #000;
        text-decoration: none;
        font-size: 17px;
        font-weight: bold;
        border-radius: 6px;
        transition: .3s;
    }

    .btn-regresar:hover {
        background: #0ff;
        box-shadow: 0 0 10px #0ff;
    }
</style>

<script>
function buscar() {
    let input = document.getElementById("buscador").value.toLowerCase();
    let filas = document.querySelectorAll("#tablaPagos tbody tr");

    filas.forEach(fila => {
        let texto = fila.textContent.toLowerCase();
        fila.style.display = texto.includes(input) ? "" : "none";
    });
}
</script>

</head>

<body>

<h1>Historial de Pagos</h1>

<div class="search-box">
    <input type="text" id="buscador" placeholder="Buscar por ID, nombre o email..." onkeyup="buscar()">
</div>

<table id="tablaPagos">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Total</th>
            <th>Tarjeta</th>
            <th>Expira</th>
            <th>Fecha Pago</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php
        if ($result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {

                // ENMASCARADO DE TARJETA
                $tarjeta = $row['numero_tarjeta'];
                $tarjeta_mask = "**** **** **** " . substr($tarjeta, -4);

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['email']}</td>
                        <td>\${$row['total']}</td>
                        <td>{$tarjeta_mask}</td>
                        <td>{$row['fecha_expiracion']}</td>
                        <td>{$row['fecha_pago']}</td>

                        <td>
                            <a class='btn btn-eliminar' href='delete_pago.php?id={$row['id']}'
                               onclick=\"return confirm('¿Seguro que quieres eliminar este registro?');\">
                               Eliminar
                            </a>
                        </td>
                    </tr>";
            }

        } else {
            echo "<tr><td colspan='8'>No hay pagos registrados</td></tr>";
        }
        ?>
    </tbody>
</table>

<a href="dashboard.php" class="btn-regresar">⬅ Regresar</a>

</body>
</html>

<?php $conn->close(); ?>
