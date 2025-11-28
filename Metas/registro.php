<?php
require_once "db.php";


$metas_query = "SELECT * FROM metas";
$metas_result = $conn->query($metas_query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Movimientos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        .btn {
            background: black;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Registrar operación</h2>

    <form action="guardar_registro.php" method="POST">
        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Dinero salida:</label>
        <input type="number" name="salida" step="1" required>

        <label>Dinero llegada:</label>
        <input type="number" name="llegada" step="1" required>

        <button class="btn">Guardar movimiento</button>
    </form>
</div>

</body>
</html>
