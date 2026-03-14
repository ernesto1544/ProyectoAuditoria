<?php
$host = "10.0.2.4";      // Si MySQL está en el mismo servidor
$user = "appuser";           // Usuario MySQL
$password = "App123*";           // Contraseña (en WAMP normalmente vacía)
$database = "bd_Ventas";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
