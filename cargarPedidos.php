<?php
header("Content-Type: application/json");
require 'db.php';

$result = $mysqli->query("SELECT * FROM pedidos ORDER BY id DESC");

$pedidos = [];
while($pedido = $result->fetch_assoc()){
    $pedidos[] = [
        "id" => $pedido['id'],
        "nombre" => $pedido['nombre'],
        "telefono" => $pedido['telefono'],
        "fechaPedido" => $pedido['fechaPedido'],
        "fechaEntrega" => $pedido['fechaEntrega'],
        "tipoServicio" => $pedido['tipoServicio'],
        "kilos" => floatval($pedido['kilos']),
        "total" => floatval($pedido['total']),   // <-- total agregado
        "estado" => $pedido['estado']
        // puedes agregar más campos si los necesitas
    ];
}

echo json_encode($pedidos);
$mysqli->close();
?>
