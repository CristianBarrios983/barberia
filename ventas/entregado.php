<?php
session_start();
require('../includes/conexion.php');

if (!isset($_GET['id'])) {
    echo "ID de venta no válido.";
    exit();
}

$id_venta = intval($_GET['id']);

// 1. Obtener los productos del pedido
$query = "SELECT id_producto, cantidad FROM detalle_venta WHERE id_venta = $id_venta";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "No hay productos en esta venta.";
    exit();
}

// 2. Sumar la cantidad al stock de cada producto
while ($row = mysqli_fetch_assoc($result)) {
    $id_producto = $row['id_producto'];
    $cantidad = $row['cantidad'];

    // Actualizar stock (sumar la cantidad al actual)
    $update = "UPDATE productos SET stock = stock - $cantidad WHERE id = $id_producto";
    mysqli_query($conn, $update);
}

// 3. Cambiar estado del pedido a "entregado"
$updateEstado = "UPDATE ventas SET estado_envio = 'entregado' WHERE id = $id_venta";
mysqli_query($conn, $updateEstado);

// 4. Redirigir con mensaje
$_SESSION['mensaje'] = "Venta entregada y stock actualizado correctamente.";
header("Location: index.php");
exit();
?>
