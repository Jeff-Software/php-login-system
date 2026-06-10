<?php
require_once("config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);

    // ENCRIPTAR CONTRASEÑA
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Verificar si ya existe el usuario
    $verificar = $conexion->query("SELECT * FROM usuarios WHERE email='$email'");

    if ($verificar->num_rows > 0) {
        echo "El usuario ya existe";
    } else {

        $sql = "INSERT INTO usuarios (nombre, email, password)
                VALUES ('$nombre', '$email', '$password')";

        if ($conexion->query($sql)) {
            echo "Registro exitoso";
        } else {
            echo "Error al registrar";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">

    <h1>Registro</h1>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <button type="submit">Registrarse</button>
    </form>

</div>

</body>
</html>