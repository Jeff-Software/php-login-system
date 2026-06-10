<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">

    <h1>📊 Panel Principal</h1>

    <h2>Bienvenido, <?php echo $usuario; ?> 👋</h2>

    <p>Sistema activo correctamente</p>

    <hr>

    <div class="cards">

        <div class="card">
            <h3>👤 Usuarios</h3>
            <p>Gestión de usuarios</p>
        </div>

        <div class="card">
            <h3>📦 Productos</h3>
            <p>Inventario (próximo)</p>
        </div>

        <div class="card">
            <h3>💰 Ventas</h3>
            <p>Registro de ventas</p>
        </div>

    </div>

    <br>

    <a href="logout.php">
        <button>Cerrar Sesión</button>
    </a>

</div>

</body>
</html>