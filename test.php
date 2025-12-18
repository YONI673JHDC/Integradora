<?php
$conexion = new mysqli("localhost", "root", "", "lavanderia");

if ($conexion->connect_error) {
    die("Fallo la conexión: " . $conexion->connect_error);
}

echo "Conexión exitosa";
?>
