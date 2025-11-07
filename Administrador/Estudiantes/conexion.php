<?php
$conexion = new mysqli("localhost", "root", "", "Asesored");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
