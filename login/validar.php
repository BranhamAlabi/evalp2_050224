<?php
session_start();
include("../db/conexion.php");

$usuario = $_POST['usuario'];
$contrasena = md5($_POST['contrasena']);

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $_SESSION['usuario'] = $usuario;
    header("Location: ../dashboard/index.php");
} else {
    header("Location: index.php?error=Credenciales incorrectas");
}
?>