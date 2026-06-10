<?php
session_start();
require_once("config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
    die("Completa todos los campos");
}

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // VERIFICAR CONTRASEÑA SEGURA
        if (password_verify($password, $user["password"])) {

            $_SESSION["usuario"] = $user["nombre"];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Contraseña incorrecta";
        }
    }else {
        echo "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- CONEXION CON EL CSS -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">

    <h1>Login</h1>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <button type="submit">Ingresar</button>
    </form>

</div>

</body>
</html>