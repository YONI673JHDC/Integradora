<?php
// eliminarPedido.php
header("Content-Type: application/json");
require 'db.php';

$ADMIN_PASS = "LavaFelix"; // CAMBIA ESTA CONTRASEÑA
$id = intval($_POST['id'] ?? 0);
$pass = $_POST['pass'] ?? '';

if ($pass !== $ADMIN_PASS) {
    echo json_encode([
        "success" => false,
        "error" => "Contraseña incorrecta"
    ]);
    exit;
}

if ($id <= 0) {
    echo json_encode([
        "success" => false,
        "error" => "ID inválido"
    ]);
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM pedidos WHERE id = ?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();
$stmt->close();
$mysqli->close();

if ($ok) {
    echo json_encode([
        "success" => true,
        "message" => "Pedido eliminado"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Error al eliminar el pedido"
    ]);
}
?>