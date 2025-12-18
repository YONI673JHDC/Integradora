<?php
require 'fpdf/fpdf.php';
require 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID inválido");
}

$q = $mysqli->query("SELECT * FROM pedidos WHERE id=$id LIMIT 1");
if ($q->num_rows === 0) {
    die("Pedido no encontrado");
}

$p = $q->fetch_assoc();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Detalle del Pedido',0,1,'C');

$pdf->Ln(5);
$pdf->SetFont('Arial','',12);

function linea($pdf, $nombre, $valor){
    $pdf->Cell(50,8,utf8_decode($nombre.':'),0,0);
    $pdf->Cell(0,8,utf8_decode($valor),0,1);
}

linea($pdf, 'Cliente', $p['nombre']);
linea($pdf, 'Telefono', $p['telefono']);
linea($pdf, 'Servicio', $p['tipoServicio']);
linea($pdf, 'Kilos', $p['kilos']);
linea($pdf, 'Entrega', $p['fechaEntrega']);
linea($pdf, 'Estado', $p['estado']);

// 🔥 Crear nombre seguro basado en el cliente
$cliente = $p['nombre'];
$clienteSeguro = preg_replace('/[^A-Za-z0-9_\-]/', '_', $cliente); // reemplaza caracteres inválidos

// 🔥 Headers para descargar automáticamente con el nombre del cliente
$nombrePDF = "pedido_" . $clienteSeguro . ".pdf";

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=$nombrePDF");
header("Cache-Control: max-age=0");

// 🔥 Generar y descargar
$pdf->Output('D', $nombrePDF);
exit;
?>
