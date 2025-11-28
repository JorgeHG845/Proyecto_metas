<?php
require_once "db.php";

$nombre = $_POST['nombre'];
$total = $_POST['total'];

$stmt = $conn->prepare("INSERT INTO metas (nombre, total) VALUES (?, ?)");
$stmt->bind_param("sd", $nombre, $total);

$stmt->execute();

header("Location: index.php");
exit;
