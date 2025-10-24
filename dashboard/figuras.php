<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/index.php");
    exit();
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST['tipo'];

    if ($tipo == "rectangulo") {
        $base = $_POST['base'];
        $altura = $_POST['altura'];
        $area = $base * $altura;
        $perimetro = 2 * ($base + $altura);
        $resultado = "Área: $area <br>Perímetro: $perimetro";
    } elseif ($tipo == "cilindro") {
        $radio = $_POST['radio'];
        $altura = $_POST['altura'];
        $area = 2 * M_PI * $radio * ($altura + $radio);
        $volumen = M_PI * pow($radio, 2) * $altura;
        $resultado = "Área: " . round($area, 2) . " <br>Volumen: " . round($volumen, 2);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Figuras</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h3>Cálculo de área y volumen</h3>
<form method="POST">
    <select name="tipo" class="form-select mb-3" required>
        <option value="">Seleccione figura</option>
        <option value="rectangulo">Rectángulo</option>
        <option value="cilindro">Cilindro</option>
    </select>

    <div id="inputs"></div>
    <button class="btn btn-success mt-2">Calcular</button>
</form>

<?php if ($resultado): ?>
<div class="alert alert-info mt-4"><?= $resultado ?></div>
<?php endif; ?>

<script>
const inputs = document.getElementById('inputs');
document.querySelector('select').addEventListener('change', e => {
  inputs.innerHTML = '';
  if (e.target.value === 'rectangulo') {
    inputs.innerHTML = `
      <input type="number" name="base" step="0.1" class="form-control mb-2" placeholder="Base" required>
      <input type="number" name="altura" step="0.1" class="form-control mb-2" placeholder="Altura" required>`;
  } else if (e.target.value === 'cilindro') {
    inputs.innerHTML = `
      <input type="number" name="radio" step="0.1" class="form-control mb-2" placeholder="Radio" required>
      <input type="number" name="altura" step="0.1" class="form-control mb-2" placeholder="Altura" required>`;
  }
});
</script>
</body>
</html>
