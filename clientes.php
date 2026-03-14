<?php
session_start();
include("config.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* =====================
   ELIMINAR CLIENTE
===================== */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Clientes WHERE id=$id");
    header("Location: clientes.php");
    exit();
}

/* =====================
   EDITAR CLIENTE (CARGA)
===================== */
$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $resultEdit = mysqli_query($conn, "SELECT * FROM Clientes WHERE id=$id");
    $editData = mysqli_fetch_assoc($resultEdit);
    $editMode = true;
}

/* =====================
   GUARDAR / ACTUALIZAR
===================== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    if (isset($_POST['id'])) {
        // ACTUALIZAR
        $id = $_POST['id'];
        $sql = "UPDATE Clientes SET
                nombre='$nombre',
                correo='$correo',
                telefono='$telefono',
                direccion='$direccion'
                WHERE id=$id";
    } else {
        // INSERTAR
        $sql = "INSERT INTO Clientes (nombre, correo, telefono, direccion)
                VALUES ('$nombre','$correo','$telefono','$direccion')";
    }

    mysqli_query($conn, $sql);
    header("Location: clientes.php");
    exit();
}

/* =====================
   LISTA CLIENTES
===================== */
$result = mysqli_query($conn, "SELECT * FROM Clientes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">Sistema de Ventas</div>
        <div>
            <a href="dashboard.php">Inicio</a>
            <a href="productos.php">Productos</a>
            <a href="ventas.php">Ventas</a>
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <!-- FORMULARIO -->
    <div class="card">
        <h2><?php echo $editMode ? "Editar Cliente" : "Agregar Cliente"; ?></h2>

        <form method="POST">
            <?php if ($editMode) { ?>
                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <?php } ?>

            <label>Nombre</label>
            <input type="text" name="nombre" required
                   value="<?php echo $editMode ? $editData['nombre'] : ''; ?>">

            <label>Correo</label>
            <input type="email" name="correo" required
                   value="<?php echo $editMode ? $editData['correo'] : ''; ?>">

            <label>Teléfono</label>
            <input type="text" name="telefono"
                   value="<?php echo $editMode ? $editData['telefono'] : ''; ?>">

            <label>Dirección</label>
            <input type="text" name="direccion"
                   value="<?php echo $editMode ? $editData['direccion'] : ''; ?>">

            <input type="submit"
                   value="<?php echo $editMode ? "Actualizar Cliente" : "Guardar Cliente"; ?>">
        </form>
    </div>

    <!-- TABLA -->
    <div class="card" style="margin-top:30px;">
        <h2>Lista de Clientes</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['correo']; ?></td>
                    <td><?php echo $row['telefono']; ?></td>
                    <td><?php echo $row['direccion']; ?></td>
                    <td>
                        <a href="clientes.php?edit=<?php echo $row['id']; ?>">✏️ Editar</a> |
                        <a href="clientes.php?delete=<?php echo $row['id']; ?>"
                           onclick="return confirm('¿Seguro que deseas eliminar este cliente?');">
                           🗑 Eliminar
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
