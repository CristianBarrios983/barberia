<?php
session_start();
require('../includes/conexion.php');

if (!isset($_SESSION['carrito']) || count($_SESSION['carrito']) === 0) {
    $_SESSION['mensaje'] = "No hay productos en el pedido.";
    header("Location: index.php");
    exit();
}

if (!isset($_POST['proveedor']) && !isset($_POST['metodo']) === 0) {
    $_SESSION['mensaje'] = "Los datos no estan completos.";
    header("Location: index.php");
    exit();
}

// Datos
$id_usuario = $_SESSION['admin-id']; // ID de quien hace el pedido
$id_proveedor = $_POST['proveedor']; // ID del proveedor
$metodo_pago = $_POST['metodo'];

// Fecha y hora actuales
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha = date("Y-m-d");
$hora = date("H:i:s");

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// Insertar el pedido
$query_pedido = "INSERT INTO pedidos (id_usuario, id_proveedor, fecha, hora, total, metodo_pago) 
                 VALUES ($id_usuario, $id_proveedor, '$fecha', '$hora', $total, '$metodo_pago')";
mysqli_query($conn, $query_pedido);

// Obtener el ID del pedido recién insertado
$pedido_id = mysqli_insert_id($conn);

// Insertar detalles del pedido
foreach ($_SESSION['carrito'] as $item) {
    $id_producto = $item['id'];
    $precio = $item['precio'];
    $cantidad = $item['cantidad'];

    $query_detalle = "INSERT INTO detalle_pedido (id_pedido, id_producto, precio, cantidad) 
                      VALUES ($pedido_id, $id_producto, $precio, $cantidad)";
    mysqli_query($conn, $query_detalle);
}

// Limpiar el carrito
unset($_SESSION['carrito']);
$_SESSION['mensaje'] = "Pedido confirmado correctamente.";

mysqli_close($conn);
header("Location: index.php");
exit();
?>
