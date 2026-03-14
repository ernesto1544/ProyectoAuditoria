<?php
session_start();
include("config.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE username='$user' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $data['username'];

        // Si no existe rol, asignar uno por defecto
        if (!isset($data['rol'])) {
            $_SESSION['rol'] = 'admin';
        } else {
            $_SESSION['rol'] = $data['rol'];
        }

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "invalid";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Sistema de Ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <div class="card">

        <!-- LOGO -->
        <div class="dashboard-header">
            <img src="assets/logo.png" alt="Logo del sistema">
            <h2>Sistema de Ventas</h2>
        </div>

        <?php if ($error == "invalid") { ?>
            <div class="alert alert-error">
                <strong>Acceso denegado</strong>
                Usuario o contraseña incorrectos.
            </div>
        <?php } ?>

        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="username" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <input type="submit" value="Ingresar">
        </form>

        <p style="text-align:center; margin-top:15px;">
            ¿No tienes cuenta?
            <a href="registro.php">Crear usuario nuevo</a>
        </p>

    </div>
</div>

</body>
</html>
