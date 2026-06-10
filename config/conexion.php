<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "bd_sistema_login";

$conexion = new mysqli($host, $user, $password, $database);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>