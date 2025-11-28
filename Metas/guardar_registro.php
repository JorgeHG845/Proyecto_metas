<?php
file_put_contents('debug.log', date('Y-m-d H:i:s') . " POST: " . print_r($_POST, true) . "\n", FILE_APPEND);
require_once "db.php";


$fecha = $_POST['fecha'] ?? '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    die("Fecha inválida: $fecha");
}
$salida  = floatval($_POST['salida'] ?? 0);
$llegada = floatval($_POST['llegada'] ?? 0);


$ganancia = $llegada - $salida;


$gasolina = $ganancia * 0.05;
$moto     = $ganancia * 0.05;


$restante = $ganancia - $gasolina - $moto;
if ($restante < 0) { $restante = 0; }


$metas_result = $conn->query("SELECT * FROM metas");
$metas = [];
while ($m = $metas_result->fetch_assoc()) $metas[] = $m;
$num_metas = count($metas);


$stmt = $conn->prepare("INSERT INTO registro (fecha, salida, llegada, ganancia, gasolina, moto, restante) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sdddddd", $fecha, $salida, $llegada, $ganancia, $gasolina, $moto, $restante);
$stmt->execute();
$id_registro = $conn->insert_id;

if (!$id_registro) {
    die("Error: no se pudo obtener el ID del registro guardado.");
}

// 7. Distribución: 50/50 hasta completar, luego todo a la que falta
$metas_status = [];
foreach ($metas as $meta) {
    $id_meta = $meta['id'];
    $stmt_ahorro = $conn->prepare("SELECT COALESCE(SUM(monto_asignado), 0) AS ahorrado FROM asignaciones WHERE meta_id = ?");
    $stmt_ahorro->bind_param("i", $id_meta);
    $stmt_ahorro->execute();
    $ahorrado = $stmt_ahorro->get_result()->fetch_assoc()['ahorrado'];
    $faltante = $meta['total'] - $ahorrado;
    $metas_status[] = [
        'id' => $id_meta,
        'faltante' => $faltante,
        'completa' => ($faltante <= 0)
    ];
}

$incompletas = array_filter($metas_status, fn($m) => !$m['completa']);
$num_incompletas = count($incompletas);

if ($num_incompletas > 0 && $restante > 0) {
    if ($num_incompletas === 1) {
        $meta = array_values($incompletas)[0];
        $monto = min($restante, $meta['faltante']);
        $stmt2 = $conn->prepare("INSERT INTO asignaciones (registro_id, meta_id, monto_asignado) VALUES (?, ?, ?)");
        $stmt2->bind_param("iid", $id_registro, $meta['id'], $monto);
        $stmt2->execute();
    } else {
        $monto_por_meta = $restante / $num_incompletas;
        foreach ($incompletas as $meta) {
            $monto = min($monto_por_meta, $meta['faltante']);
            $stmt2 = $conn->prepare("INSERT INTO asignaciones (registro_id, meta_id, monto_asignado) VALUES (?, ?, ?)");
            $stmt2->bind_param("iid", $id_registro, $meta['id'], $monto);
            $stmt2->execute();
        }
    }
}

// 8. Redirigir
header("Location: index.php?viaje=ok");
exit;
?>