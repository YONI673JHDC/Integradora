<?php
header("Content-Type: application/json");
require 'db.php';

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$fechaPedido = $_POST['fechaPedido'] ?? '';
$fechaEntrega = $_POST['fechaEntrega'] ?? '';
$tipoServicio = $_POST['tipoServicio'] ?? '';
$tipoCobija = $_POST['tipoCobija'] ?? null;
$cantCobijas = intval($_POST['cantCobijas'] ?? 0);
$tipoEdredon = $_POST['tipoEdredon'] ?? null;
$cantEdredon = intval($_POST['cantEdredon'] ?? 0);
$cantPrendas = intval($_POST['cantPrendas'] ?? 0);
$kilos = floatval($_POST['kilos'] ?? 0);
$llegoEn = $_POST['llegoEn'] ?? '';
$detalles = $_POST['detalles'] ?? '';
$modoEntrega = $_POST['modoEntrega'];

if (strlen($telefono) != 10 || !preg_match('/^[0-9]{10}$/', $telefono)) {
    echo json_encode(["success" => false, "error" => "Teléfono inválido"]);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO pedidos
  (nombre, telefono, fechaPedido, fechaEntrega, tipoServicio, tipoCobija, cantCobijas, tipoEdredon, cantEdredon, cantPrendas, kilos, llegoEn, detalles, estado, modoEntrega)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente', ?)");

if (!$stmt) {
    echo json_encode(["success" => false, "error" => $mysqli->error]);
    exit;
}

$stmt->bind_param("ssssssiisidsss",
    $nombre, $telefono, $fechaPedido, $fechaEntrega, $tipoServicio,
    $tipoCobija, $cantCobijas, $tipoEdredon, $cantEdredon,
    $cantPrendas, $kilos, $llegoEn, $detalles, $modoEntrega
);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>
