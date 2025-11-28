<?php
require_once "db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM metas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$meta = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Meta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 20px;
        }
        .container {
            max-width: 500px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 10px;
        }
        input {
            width: 100%;
            margin-top: 8px;
            padding: 8px;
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
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Meta</h2>

    <form action="guardar_edicion.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $meta['id']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $meta['nombre']; ?>" required>

        <label>Total:</label>
        <input type="number" name="total" value="<?php echo $meta['total']; ?>" required>

        <button class="btn">Guardar cambios</button>
    </form>
</div>

</body>
</html>
