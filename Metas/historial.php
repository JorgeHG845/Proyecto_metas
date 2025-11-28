<?php
require_once "db.php";


$query = "SELECT * FROM registro ORDER BY fecha DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Viajes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 20px;
        }
        .container {
            max-width: 700px;
            background: white;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📋 Historial de Viajes</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Salida</th>
                    <th>Llegada</th>
                    <th>Ganancia</th>
                    <th>Gasolina</th>
                    <th>Moto</th>
                    <th>Restante</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['fecha']; ?></td>
                        <td>$<?php echo number_format($row['salida'], 0); ?></td>
                        <td>$<?php echo number_format($row['llegada'], 0); ?></td>
                        <td>$<?php echo number_format($row['ganancia'], 0); ?></td>
                        <td>$<?php echo number_format($row['gasolina'], 0); ?></td>
                        <td>$<?php echo number_format($row['moto'], 0); ?></td>
                        <td>$<?php echo number_format($row['restante'], 0); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;">No hay viajes registrados aún.</p>
    <?php endif; ?>

    <a class="btn" href="index.php">← Volver a Mis Metas</a>
</div>

</body>
</html>