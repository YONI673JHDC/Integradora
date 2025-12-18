<?php
header("Content-Type: application/json");
require 'db.php';

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) { 
    echo json_encode(["success"=>false, "error"=>"ID inválido"]); 
    exit; 
}

// Campos opcionales
$kilos = isset($_POST['kilos']) ? floatval($_POST['kilos']) : null;
$total = isset($_POST['total']) ? floatval($_POST['total']) : null;

if($kilos !== null && $total !== null){
    // Actualiza kilos y total
    $stmt = $mysqli->prepare("UPDATE pedidos SET kilos = ?, total = ? WHERE id = ?");
    $stmt->bind_param("ddi", $kilos, $total, $id);
} else {
    // Solo actualiza estado
    $stmt = $mysqli->prepare("UPDATE pedidos SET estado='Entregado' WHERE id = ?");
    $stmt->bind_param("i", $id);
}

$ok = $stmt->execute();
$stmt->close();
$mysqli->close();

echo json_encode(["success" => $ok]);
?>
