<?php
require_once "db.php";


$query = "
    SELECT m.id, m.nombre, m.total, 
           COALESCE(SUM(a.monto_asignado), 0) AS ahorrado
    FROM metas m
    LEFT JOIN asignaciones a ON m.id = a.meta_id
    GROUP BY m.id
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">    
<head>
    <meta charset="UTF-8">
    <title>Mis Metas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            margin: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 500px;
            background: white;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        .btn {
            margin-top: 10px;
            width: 100%;
            padding: 10px;
            background: black;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .meta {
            background: #eaeaea;
            padding: 10px;
            border-radius: 6px;
            margin-top: 10px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 20px;
        }


        .progress {
            background: #ccc;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
            height: 20px;
        }
        .progress-bar {
            background: #28a745;
            color: white;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="registro.php" class="btn btn-primary">🛵 Registrar Nuevo Viaje</a>

 
    <a href="historial.php" class="btn btn-primary">📋 Ver Historial de Viajes</a>

    <h2>Mis Metas</h2>

    <?php if (isset($_GET['viaje']) && $_GET['viaje'] == 'ok'): ?>
        <div style="background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-bottom:15px;">
            ✅ Viaje registrado y dinero distribuido a tus metas.
        </div>
    <?php endif; ?>

    <h3>Agregar nueva meta</h3>
    <form action="nueva_meta.php" method="POST">
        <label>Nombre de la meta:</label>
        <input type="text" name="nombre" required>

        <label>Monto objetivo:</label>
        <input type="number" name="total" required>

        <button class="btn">Guardar meta</button>
    </form>

    <h3>Metas actuales</h3>

    <?php while($row = $result->fetch_assoc()) {
  
        $total = $row['total'];
        $ahorrado = $row['ahorrado'];
        $porcentaje = $total > 0 ? round(($ahorrado / $total) * 100) : 0;
    ?>
    <div class="meta">
        <strong><?php echo $row['nombre']; ?></strong><br>
        Objetivo: $<?php echo number_format($total, 0); ?><br>
        Ahorrado: $<?php echo number_format($ahorrado, 0); ?>


        <div class="progress">
            <div class="progress-bar" style="width: <?php echo $porcentaje; ?>%">
                <?php echo $porcentaje; ?>%
            </div>
        </div>

        <form action="editar_meta.php" method="GET" style="margin-top: 8px;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button class="btn">Editar</button>
        </form>

        <form action="eliminar_meta.php" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta meta?');">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button class="btn" style="background:red;">Eliminar</button>
        </form>
    </div>
    <?php } ?>

</div>

</body>
</html>