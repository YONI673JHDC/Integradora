<?php
session_start();

// Usuario y contraseña correctos
$usuario_correcto = "admin";
$pass_correcta = "Lava123"; // <-- AQUÍ CAMBIAS TU CONTRASEÑA

// Datos enviados desde el formulario
$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Validar
if ($usuario === $usuario_correcto && $password === $pass_correcta) {
    $_SESSION['logueado'] = true;
    header("Location: Index.php"); // <-- archivo al que quieres entrar
    exit;
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location.href='index.html';</script>";
    exit;
}
?>
