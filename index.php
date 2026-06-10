<?php
session_start();

if (isset($_SESSION["usuario"])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <div class="container">
        <h1>Bienvenido al Sistema</h1>

        <p>Selecciona una opción:</p>

        <a href="login.php">
            <button>Iniciar Sesión</button>
        </a>

        <a href="register.php">
            <button>Registrarse</button>
        </a>
    </div>

</body>
</html>