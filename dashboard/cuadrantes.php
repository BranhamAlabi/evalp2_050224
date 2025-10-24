<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/index.php");
    exit();
}

$resultado = "";
$cuadrante = "";
$x_val = 0;
$y_val = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $x_val = floatval($_POST['x']);
    $y_val = floatval($_POST['y']);

    if ($x_val == 0 && $y_val == 0) {
        $resultado = "El punto está en el origen (0,0)";
        $cuadrante = "origen";
    } elseif ($x_val == 0) {
        $resultado = "El punto está sobre el eje Y";
        $cuadrante = "eje_y";
    } elseif ($y_val == 0) {
        $resultado = "El punto está sobre el eje X";
        $cuadrante = "eje_x";
    } elseif ($x_val > 0 && $y_val > 0) {
        $resultado = "I Cuadrante";
        $cuadrante = "I";
    } elseif ($x_val < 0 && $y_val > 0) {
        $resultado = "II Cuadrante";
        $cuadrante = "II";
    } elseif ($x_val < 0 && $y_val < 0) {
        $resultado = "III Cuadrante";
        $cuadrante = "III";
    } elseif ($x_val > 0 && $y_val < 0) {
        $resultado = "IV Cuadrante";
        $cuadrante = "IV";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identificación de Cuadrantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            max-width: 600px;
            width: 100%;
        }
        .card h3 {
            color: #333;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #74b9ff;
            box-shadow: 0 0 0 0.2rem rgba(116, 185, 255, 0.25);
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 10px 0 0 10px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .alert {
            border-radius: 10px;
            font-weight: 500;
        }
        .icon-header {
            text-align: center;
            margin-bottom: 10px;
        }
        .icon-header i {
            font-size: 3rem;
            color: #74b9ff;
        }
        #plano {
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-top: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>
    <div class="card p-4 shadow">
        <div class="icon-header">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3>Identificación de Cuadrantes</h3>
        <form method="POST" id="cuadranteForm">
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-arrows-alt-h"></i></span>
                <input type="number" name="x" step="0.1" class="form-control" placeholder="Valor de X" required>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-arrows-alt-v"></i></span>
                <input type="number" name="y" step="0.1" class="form-control" placeholder="Valor de Y" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Determinar Cuadrante</button>
        </form>

        <?php if ($resultado): ?>
            <div class="alert alert-info mt-3 text-center" role="alert">
                <i class="fas fa-info-circle"></i> <?= htmlspecialchars($resultado) ?>
            </div>
            <canvas id="plano" width="400" height="400"></canvas>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('cuadranteForm').addEventListener('submit', function(e) {
            const x = document.querySelector('input[name="x"]').value.trim();
            const y = document.querySelector('input[name="y"]').value.trim();
            if (x === '' || y === '') {
                e.preventDefault();
                alert('Por favor, ingresa valores válidos para X e Y.');
            }
        });

        <?php if ($resultado): ?>
        const canvas = document.getElementById('plano');
        const ctx = canvas.getContext('2d');
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        const scale = 20; // Unidades por pixel

        // Dibujar ejes
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(0, centerY);
        ctx.lineTo(canvas.width, centerY);
        ctx.moveTo(centerX, 0);
        ctx.lineTo(centerX, canvas.height);
        ctx.stroke();

        // Etiquetas de ejes
        ctx.fillStyle = '#000';
        ctx.font = '12px Arial';
        ctx.fillText('X', canvas.width - 10, centerY - 10);
        ctx.fillText('Y', centerX + 10, 10);

        // Colorear cuadrantes
        ctx.fillStyle = 'rgba(255, 0, 0, 0.1)'; // Rojo para I
        ctx.fillRect(centerX, 0, centerX, centerY);
        ctx.fillStyle = 'rgba(0, 255, 0, 0.1)'; // Verde para II
        ctx.fillRect(0, 0, centerX, centerY);
        ctx.fillStyle = 'rgba(0, 0, 255, 0.1)'; // Azul para III
        ctx.fillRect(0, centerY, centerX, centerY);
        ctx.fillStyle = 'rgba(255, 255, 0, 0.1)'; // Amarillo para IV
        ctx.fillRect(centerX, centerY, centerX, centerY);

        // Marcar punto
        const x = <?php echo $x_val; ?>;
        const y = <?php echo $y_val; ?>;
        const px = centerX + x * scale;
        const py = centerY - y * scale; // Y invertido en canvas
        ctx.fillStyle = '#ff0000';
        ctx.beginPath();
        ctx.arc(px, py, 5, 0, 2 * Math.PI);
        ctx.fill();

        // Etiqueta del punto
        ctx.fillStyle = '#000';
        ctx.fillText(`(${x}, ${y})`, px + 10, py - 10);

        // Resaltar cuadrante
        const cuadrante = '<?php echo $cuadrante; ?>';
        ctx.strokeStyle = '#ff0000';
        ctx.lineWidth = 3;
        if (cuadrante === 'I') {
            ctx.strokeRect(centerX, 0, centerX, centerY);
        } else if (cuadrante === 'II') {
            ctx.strokeRect(0, 0, centerX, centerY);
        } else if (cuadrante === 'III') {
            ctx.strokeRect(0, centerY, centerX, centerY);
        } else if (cuadrante === 'IV') {
            ctx.strokeRect(centerX, centerY, centerX, centerY);
        }
        <?php endif; ?>
    </script>
</body>
</html>
