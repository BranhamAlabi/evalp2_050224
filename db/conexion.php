<?php
$conexion = new mysqli("localhost", "root", "", "BA_examen_050224");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>