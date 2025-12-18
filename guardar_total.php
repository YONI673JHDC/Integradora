<?php
require 'db.php';

$nombre = $_POST['nombre'] ?? '';
$total = floatval($_POST['total'] ?? 0);

if ($nombre && $total > 0) {
    // Actualizar todos los pedidos pendientes de ese cliente con el total
    $sql = "UPDATE pedidos SET total = $total WHERE nombre_cliente = ? AND estado='pendiente'";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('s', $nombre);

    if($stmt->execute()){
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false, 'error'=>$stmt->error]);
    }
} else {
    echo json_encode(['success'=>false, 'error'=>'Faltan datos']);
}
?>
