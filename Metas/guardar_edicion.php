<?php
require_once "db.php";


if (!isset($_POST['id']) || !isset($_POST['nombre']) || !isset($_POST['total'])) {
    die("Error: Faltan datos.");
}

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$total = $_POST['total'];


$query = "UPDATE metas SET nombre = ?, total = ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sdi", $nombre, $total, $id);

if ($stmt->execute()) {

    header("Location: index.php");
    exit();
} else {
    echo "Error al actualizar la meta.";
}
