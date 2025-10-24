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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Área y Volumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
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
            max-width: 500px;
            width: 100%;
        }
        .card h3 {
            color: #333;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-select {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 16px;
        }
        .form-select:focus {
            border-color: #00b894;
            box-shadow: 0 0 0 0.2rem rgba(0, 184, 148, 0.25);
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #00b894;
            box-shadow: 0 0 0 0.2rem rgba(0, 184, 148, 0.25);
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 10px 0 0 10px;
        }
        .btn-success {
            background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-success:hover {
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
            color: #00b894;
        }
    </style>
</head>
<body>
    <div class="card p-4 shadow">
        <div class="icon-header">
            <i class="fas fa-shapes"></i>
        </div>
        <h3>Cálculo de Área y Volumen</h3>
        <form method="POST" id="figuraForm">
            <div class="mb-3">
                <select name="tipo" class="form-select" required>
                    <option value="">Seleccione figura</option>
                    <option value="rectangulo">Rectángulo</option>
                    <option value="cilindro">Cilindro</option>
                </select>
            </div>

            <div id="inputs"></div>
            <button type="submit" class="btn btn-success w-100 mt-3">Calcular</button>
        </form>

        <?php if ($resultado): ?>
            <div class="alert alert-info mt-4 text-center" role="alert">
                <i class="fas fa-calculator"></i> <?= htmlspecialchars($resultado) ?>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const inputs = document.getElementById('inputs');
        const select = document.querySelector('select[name="tipo"]');
        select.addEventListener('change', function() {
            inputs.innerHTML = '';
            if (this.value === 'rectangulo') {
                inputs.innerHTML = `
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fas fa-arrows-alt-h"></i></span>
                        <input type="number" name="base" step="0.1" class="form-control" placeholder="Base" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fas fa-arrows-alt-v"></i></span>
                        <input type="number" name="altura" step="0.1" class="form-control" placeholder="Altura" required>
                    </div>`;
            } else if (this.value === 'cilindro') {
                inputs.innerHTML = `
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fas fa-circle"></i></span>
                        <input type="number" name="radio" step="0.1" class="form-control" placeholder="Radio" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fas fa-arrows-alt-v"></i></span>
                        <input type="number" name="altura" step="0.1" class="form-control" placeholder="Altura" required>
                    </div>`;
            }
        });

        document.getElementById('figuraForm').addEventListener('submit', function(e) {
            const tipo = select.value;
            if (!tipo) {
                e.preventDefault();
                alert('Por favor, selecciona una figura.');
                return;
            }
            const requiredInputs = inputs.querySelectorAll('input[required]');
            for (let input of requiredInputs) {
                if (!input.value.trim()) {
                    e.preventDefault();
                    alert('Por favor, completa todos los campos requeridos.');
                    return;
                }
            }
        });
    </script>
</body>
</html>
