<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/index.php");
    exit();
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $x = $_POST['x'];
    $y = $_POST['y'];

    if ($x == 0 && $y == 0) $resultado = "El punto está en el origen (0,0)";
    elseif ($x == 0) $resultado = "El punto está sobre el eje Y";
    elseif ($y == 0) $resultado = "El punto está sobre el eje X";
    elseif ($x > 0 && $y > 0) $resultado = "I Cuadrante";
    elseif ($x < 0 && $y > 0) $resultado = "II Cuadrante";
    elseif ($x < 0 && $y < 0) $resultado = "III Cuadrante";
    elseif ($x > 0 && $y < 0) $resultado = "IV Cuadrante";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Identificación de cuadrantes</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h3>Identificación de cuadrantes</h3>
<form method="POST" class="mb-3">
    <input type="number" name="x" step="0.1" class="form-control mb-2" placeholder="Valor de X" required>
    <input type="number" name="y" step="0.1" class="form-control mb-2" placeholder="Valor de Y" required>
    <button class="btn btn-primary">Determinar cuadrante</button>
</form>

<?php if ($resultado): ?>
<div class="alert alert-info"><?= $resultado ?></div>
<?php endif; ?>
</body>
</html>
