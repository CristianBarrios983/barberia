<?php
session_start();
require('../includes/conexion.php');

// Verificar si el usuario ha iniciado sesión como admin
    if (isset($_SESSION['admin'])) {
        // Validar ID del pedido
        if (!isset($_GET['id'])) {
            echo "ID de pedido no válido.";
            exit();
        }

$id_pedido = intval($_GET['id']);

// Obtener datos del pedido
$pedidoQuery = "SELECT pedidos.*, proveedores.nombre AS proveedor_nombre
                FROM pedidos
                INNER JOIN proveedores ON pedidos.id_proveedor = proveedores.id
                WHERE pedidos.id = $id_pedido";

$pedidoResult = mysqli_query($conn, $pedidoQuery);

if (!$pedidoResult || mysqli_num_rows($pedidoResult) == 0) {
    echo "Pedido no encontrado.";
    exit();
}

$pedido = mysqli_fetch_assoc($pedidoResult);

// Obtener detalles del pedido
$detalleQuery = "SELECT detalle_pedido.*, productos.nombre AS producto_nombre
                 FROM detalle_pedido
                 INNER JOIN productos ON detalle_pedido.id_producto = productos.id
                 WHERE detalle_pedido.id_pedido = $id_pedido";

$detalleResult = mysqli_query($conn, $detalleQuery);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detalle del Pedido</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<?php include('../includes/menu.php'); ?>

<div class="container my-5">
    <h2 class="mb-4">Detalle del Pedido #<?= $pedido['id']; ?></h2>

    <div class="mb-3">
        <p><strong>Proveedor:</strong> <?= $pedido['proveedor_nombre']; ?></p>
        <p><strong>Fecha:</strong> <?= $pedido['fecha']; ?></p>
        <p><strong>Hora:</strong> <?= $pedido['hora']; ?></p>
        <p><strong>Método de Pago:</strong> <?= $pedido['metodo_pago']; ?></p>
        <p><strong>Estado:</strong> <?= $pedido['estado']; ?></p>
    </div>

    <h4>Productos del Pedido</h4>
    <?php if (mysqli_num_rows($detalleResult) > 0): ?>
    <table class="table table-bordered text-center">
        <thead class="table-secondary">
            <tr>
                <th>Producto</th>
                <th>Precio Unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            while ($item = mysqli_fetch_assoc($detalleResult)):
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $item['producto_nombre']; ?></td>
                <td>$<?= number_format($item['precio'], 2); ?></td>
                <td><?= $item['cantidad']; ?></td>
                <td>$<?= number_format($subtotal, 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr class="table-dark">
                <th colspan="3">Total</th>
                <th>$<?= number_format($total, 2); ?></th>
            </tr>
        </tfoot>
    </table>
    <?php else: ?>
        <p>No hay productos registrados en este pedido.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-3">Volver a pedidos</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
    }else{
        // El usuario admin no ha iniciado sesión, redirigir a una página de inicio de sesión
        header("Location: ../login.php");
        exit();
    }
?>
