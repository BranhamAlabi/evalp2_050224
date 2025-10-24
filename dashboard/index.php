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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #a29bfe 0%, #6c5ce7 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
        }
        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.8);
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s;
        }
        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: white;
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            max-width: 600px;
            margin: 0 auto;
        }
        .card h2 {
            color: #333;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }
        .card p {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
        }
        .list-group-item {
            border: none;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
            background: rgba(255, 255, 255, 0.8);
        }
        .list-group-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .list-group-item a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .list-group-item a:hover {
            color: #6c5ce7;
        }
        .icon {
            margin-right: 10px;
            font-size: 1.2rem;
            color: #6c5ce7;
        }
        .welcome-icon {
            font-size: 2rem;
            color: #6c5ce7;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-code"></i> Evaluación PHP</a>
            <div class="d-flex">
                <a href="../login/logout.php" class="btn btn-outline-light"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card p-4 shadow">
            <h2><i class="fas fa-user-circle welcome-icon"></i>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋</h2>
            <p>Selecciona el ejercicio que deseas realizar:</p>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <a href="figuras.php">
                        <i class="fas fa-shapes icon"></i>Ejercicio 2: Cálculo de área y volumen
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="cuadrantes.php">
                        <i class="fas fa-chart-line icon"></i>Ejercicio 3: Identificación de cuadrantes
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
