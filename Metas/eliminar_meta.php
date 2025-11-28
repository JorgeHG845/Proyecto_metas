<?php
require_once "db.php";

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM metas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;
