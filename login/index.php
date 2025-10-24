<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: ../dashboard/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 22rem;">
        <h4 class="text-center mb-3">Inicio de sesión</h4>
        <form action="validar.php" method="POST">
            <input type="text" name="usuario" class="form-control mb-3" placeholder="Usuario" required>
            <input type="password" name="contrasena" class="form-control mb-3" placeholder="Contraseña" required>
            <button class="btn btn-primary w-100">Ingresar</button>
        </form>
        <?php if(isset($_GET['error'])) echo "<p class='text-danger mt-3 text-center'>".$_GET['error']."</p>"; ?>
    </div>
</body>
</html>
