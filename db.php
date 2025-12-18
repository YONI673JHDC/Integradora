<?php
// db.php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; // cambia si tienes contraseña
$DB_NAME = "lavanderia";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection error: " . $mysqli->connect_error]);
    exit;
}
$mysqli->set_charset("utf8mb4");
?>
