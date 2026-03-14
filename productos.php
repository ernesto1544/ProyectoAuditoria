<?php
session_start();
include("config.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* =====================
   ELIMINAR PRODUCTO
===================== */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM Productos WHERE id=$id");
    header("Location: productos.php");
    exit();
}

/* =====================
   EDITAR PRODUCTO (CARGA)
===================== */
$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $resEdit = mysqli_query($conn, "SELECT * FROM Productos WHERE id=$id");
    $editData = mysqli_fetch_assoc($resEdit);
    $editMode = true;
}

/* =====================
   GUARDAR / ACTUALIZAR
===================== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $sql = "UPDATE Productos SET
                nombre='$nombre',
                precio='$precio',
                stock='$stock'
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO Productos (nombre, precio, stock)
                VALUES ('$nombre','$precio','$stock')";
    }

    mysqli_query($conn, $sql);
    header("Location: productos.php");
    exit();
}

/* =====================
   LISTA PRODUCTOS
===================== */
$result = mysqli_query($conn, "SELECT * FROM Productos");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="navbar">
        <div class="logo">Sistema de Ventas</div>
        <div>
            <a href="dashboard.php">Inicio</a>
            <a href="clientes.php">Clientes</a>
            <a href="ventas.php">Ventas</a>
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <div class="card">
        <h2><?php echo $editMode ? "Editar Producto" : "Agregar Producto"; ?></h2>

        <form method="POST">
            <?php if ($editMode) { ?>
                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <?php } ?>

            <label>Nombre</label>
            <input type="text" name="nombre" required
                   value="<?php echo $editMode ? $editData['nombre'] : ''; ?>">

            <label>Precio</label>
            <input type="number" step="0.01" name="precio" required
                   value="<?php echo $editMode ? $editData['precio'] : ''; ?>">

            <label>Stock</label>
            <input type="number" name="stock" required
                   value="<?php echo $editMode ? $editData['stock'] : ''; ?>">

            <input type="submit"
                   value="<?php echo $editMode ? "Actualizar Producto" : "Guardar Producto"; ?>">
        </form>
    </div>

    <div class="card" style="margin-top:30px;">
        <h2>Lista de Productos</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td>Q <?php echo $row['precio']; ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <a href="productos.php?edit=<?php echo $row['id']; ?>">✏️ Editar</a> |
                        <a href="productos.php?delete=<?php echo $row['id']; ?>"
                           onclick="return confirm('¿Eliminar este producto?');">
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
