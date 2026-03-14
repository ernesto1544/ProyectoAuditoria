<?php
session_start();
include("config.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$error = "";

/* =====================
   ELIMINAR VENTA
===================== */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Recuperar producto y cantidad para devolver stock
    $resVenta = mysqli_query($conn, "SELECT producto_id, cantidad FROM Ventas WHERE id=$id");
    $venta = mysqli_fetch_assoc($resVenta);

    mysqli_query($conn, "UPDATE Productos 
                         SET stock = stock + {$venta['cantidad']} 
                         WHERE id = {$venta['producto_id']}");

    mysqli_query($conn, "DELETE FROM Ventas WHERE id=$id");
    header("Location: ventas.php");
    exit();
}

/* =====================
   CARGA PARA EDITAR
===================== */
$editMode = false;
$editData = [];

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $resEdit = mysqli_query($conn, "SELECT * FROM Ventas WHERE id=$id");
    $editData = mysqli_fetch_assoc($resEdit);
    $editMode = true;
}

/* =====================
   GUARDAR / ACTUALIZAR
===================== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cliente  = $_POST['cliente'];
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];

    // CONSULTAR STOCK ACTUAL
    $resStock = mysqli_query($conn, "SELECT stock FROM Productos WHERE id=$producto");
    $dataStock = mysqli_fetch_assoc($resStock);
    $stockActual = $dataStock['stock'];

    if ($editMode) {
        // Si es edición, obtener cantidad anterior
        $resOld = mysqli_query($conn, "SELECT cantidad, producto_id FROM Ventas WHERE id={$_POST['id']}");
        $old = mysqli_fetch_assoc($resOld);

        // Devolver stock anterior
        mysqli_query($conn, "UPDATE Productos 
                             SET stock = stock + {$old['cantidad']} 
                             WHERE id = {$old['producto_id']}");

        // Recalcular stock disponible
        $resStock = mysqli_query($conn, "SELECT stock FROM Productos WHERE id=$producto");
        $dataStock = mysqli_fetch_assoc($resStock);
        $stockActual = $dataStock['stock'];
    }

    if ($cantidad > $stockActual) {
        $error = "stock";
    } else {

        if ($editMode) {
            $id = $_POST['id'];

            mysqli_query($conn, "UPDATE Ventas SET
                cliente_id='$cliente',
                producto_id='$producto',
                cantidad='$cantidad'
                WHERE id=$id");

        } else {
            mysqli_query($conn, "INSERT INTO Ventas (cliente_id, producto_id, cantidad)
                                 VALUES ('$cliente','$producto','$cantidad')");
        }

        // DESCONTAR STOCK
        mysqli_query($conn, "UPDATE Productos 
                             SET stock = stock - $cantidad 
                             WHERE id = $producto");

        header("Location: ventas.php");
        exit();
    }
}

/* =====================
   DATOS PARA FORMULARIO
===================== */
$clientes = mysqli_query($conn, "SELECT * FROM Clientes");
$productos = mysqli_query($conn, "SELECT * FROM Productos");

/* =====================
   LISTADO DE VENTAS
===================== */
$ventas = mysqli_query($conn, "
    SELECT Ventas.id, Clientes.nombre AS cliente,
           Productos.nombre AS producto, cantidad, fecha
    FROM Ventas
    INNER JOIN Clientes ON Ventas.cliente_id = Clientes.id
    INNER JOIN Productos ON Ventas.producto_id = Productos.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="navbar">
        <div class="logo">Sistema de Ventas</div>
        <div>
            <a href="dashboard.php">Inicio</a>
            <a href="clientes.php">Clientes</a>
            <a href="productos.php">Productos</a>
            <a href="logout.php">Salir</a>
        </div>
    </div>

    <div class="card">
        <h2><?php echo $editMode ? "Editar Venta" : "Registrar Venta"; ?></h2>

        <?php if ($error == "stock") { ?>
            <div class="alert alert-warning">
                <strong>Stock insuficiente</strong>
                No hay inventario suficiente para completar esta venta.
            </div>
        <?php } ?>

        <form method="POST">
            <?php if ($editMode) { ?>
                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <?php } ?>

            <label>Cliente</label>
            <select name="cliente">
                <?php while($c = mysqli_fetch_assoc($clientes)) { ?>
                    <option value="<?php echo $c['id']; ?>"
                        <?php if ($editMode && $editData['cliente_id'] == $c['id']) echo "selected"; ?>>
                        <?php echo $c['nombre']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Producto</label>
            <select name="producto">
                <?php while($p = mysqli_fetch_assoc($productos)) { ?>
                    <option value="<?php echo $p['id']; ?>"
                        <?php if ($editMode && $editData['producto_id'] == $p['id']) echo "selected"; ?>>
                        <?php echo $p['nombre']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Cantidad</label>
            <input type="number" name="cantidad" min="1" required
                   value="<?php echo $editMode ? $editData['cantidad'] : ''; ?>">

            <input type="submit"
                   value="<?php echo $editMode ? "Actualizar Venta" : "Guardar Venta"; ?>">
        </form>
    </div>

    <div class="card" style="margin-top:30px;">
        <h2>Historial de Ventas</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($v = mysqli_fetch_assoc($ventas)) { ?>
                <tr>
                    <td><?php echo $v['id']; ?></td>
                    <td><?php echo $v['cliente']; ?></td>
                    <td><?php echo $v['producto']; ?></td>
                    <td><?php echo $v['cantidad']; ?></td>
                    <td><?php echo $v['fecha']; ?></td>
                    <td>
                        <a href="ventas.php?edit=<?php echo $v['id']; ?>">✏️ Editar</a> |
                        <a href="ventas.php?delete=<?php echo $v['id']; ?>"
                           onclick="return confirm('¿Eliminar esta venta?');">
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
