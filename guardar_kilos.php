<?php
require 'db.php';

$pedido_id = intval($_POST['pedido_id'] ?? 0);
$kilos = floatval($_POST['kilos'] ?? 0);
$total = floatval($_POST['total'] ?? 0);

if($pedido_id > 0){
    $stmt = $mysqli->prepare("UPDATE pedidos SET kilos = ?, total = ? WHERE id = ?");
    $stmt->bind_param("ddi", $kilos, $total, $pedido_id);

    if($stmt->execute()){
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false, 'error'=>$stmt->error]);
    }
} else {
    echo json_encode(['success'=>false, 'error'=>'ID de pedido inválido']);
}
?>
