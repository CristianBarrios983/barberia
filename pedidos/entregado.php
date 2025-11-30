<?php
session_start();
require('../includes/conexion.php');

if (!isset($_GET['id'])) {
    echo "ID de pedido no válido.";
    exit();
}

$id_pedido = intval($_GET['id']);

// 1. Obtener los productos del pedido
$query = "SELECT id_producto, cantidad FROM detalle_pedido WHERE id_pedido = $id_pedido";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "No hay productos en este pedido.";
    exit();
}

// 2. Sumar la cantidad al stock de cada producto
while ($row = mysqli_fetch_assoc($result)) {
    $id_producto = $row['id_producto'];
    $cantidad = $row['cantidad'];

    // Actualizar stock (sumar la cantidad al actual)
    $update = "UPDATE productos SET stock = stock + $cantidad WHERE id = $id_producto";
    mysqli_query($conn, $update);
}

// 3. Cambiar estado del pedido a "entregado"
$updateEstado = "UPDATE pedidos SET estado = 'entregado' WHERE id = $id_pedido";
mysqli_query($conn, $updateEstado);

// 4. Redirigir con mensaje
$_SESSION['mensaje'] = "Pedido confirmado y stock actualizado correctamente.";
header("Location: index.php");
exit();
?>
