<?php
session_start();
include("config.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Verificar si el usuario ya existe
    $check = mysqli_query($conn, "SELECT * FROM usuarios WHERE username='$user'");

    if (mysqli_num_rows($check) > 0) {
        $msg = "exists";
    } else {
        mysqli_query($conn,
            "INSERT INTO usuarios (username, password)
             VALUES ('$user','$pass')"
        );
        $msg = "ok";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro | Sistema de Ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <div class="card">

        <!-- LOGO -->
        <div class="dashboard-header">
            <img src="assets/logo.png" alt="Logo del sistema">
            <h2>Crear Usuario</h2>
        </div>

        <?php if ($msg == "ok") { ?>
            <div class="alert alert-success">
                Usuario creado correctamente.
                <a href="login.php">Iniciar sesión</a>
            </div>
        <?php } ?>

        <?php if ($msg == "exists") { ?>
            <div class="alert alert-error">
                El usuario ya existe.
            </div>
        <?php } ?>

        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="username" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <input type="submit" value="Registrar">
        </form>

        <p style="text-align:center; margin-top:15px;">
            <a href="login.php">Volver al login</a>
        </p>

    </div>
</div>

</body>
</html>
