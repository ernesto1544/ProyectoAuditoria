<?php
session_start();

/* =====================
   VALIDAR SESIÓN
===================== */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* =====================
   ASIGNAR ROL POR DEFECTO
   (SIN TOCAR LA BD)
===================== */
if (!isset($_SESSION['rol'])) {
    // Rol por defecto para evitar warnings
    $_SESSION['rol'] = 'admin'; 
}

/* =====================
   RESTRINGIR VENDEDOR
===================== */
if ($_SESSION['rol'] == 'vendedor') {
    header("Location: ventas.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Principal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">Sistema de Ventas</div>
        <div>
            <a href="clientes.php">Clientes</a>
            <a href="productos.php">Productos</a>
            <a href="ventas.php">Ventas</a>
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <!-- PANEL PRINCIPAL -->
    <div class="card">

        <div class="dashboard-header">
            <!-- LOGO -->
            <img src="assets/logo.png" alt="Logo del sistema">

            <h1>Sistema de Gestión de Ventas</h1>
            <p>Proyecto Final – Auditoría Informática</p>
        </div>

        <h2>Integrantes del Equipo</h2>

        <div class="team">
            <div class="member">👤 Swany Celine Rivera Hernández</div>
            <div class="member">👤 Lisdy Jamileth Guadalupe Cervantes Duarte</div>
            <div class="member">👤 Diego Francisco García Martínez</div>
            <div class="member">👤 Fredy Ernesto Osoy Deocute</div>
        </div>

    </div>

</div>

</body>
</html>
