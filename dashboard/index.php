<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel principal</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Evaluación PHP</a>
    <div class="d-flex">
      <a href="../login/logout.php" class="btn btn-outline-light">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?> 👋</h2>
  <p>Selecciona el ejercicio:</p>
  <ul>
    <li><a href="figuras.php">Ejercicio 2: Cálculo de área y volumen</a></li>
    <li><a href="cuadrantes.php">Ejercicio 3: Identificación de cuadrantes</a></li>
  </ul>
</div>
</body>
</html>
