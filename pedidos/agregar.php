<?php
session_start();
require('../includes/conexion.php');

if (isset($_POST['producto_id'], $_POST['cantidad'])) {
    $id = intval($_POST['producto_id']);
    $cantidad = intval($_POST['cantidad']);

    // Validar cantidad
    if ($cantidad <= 0) {
        $_SESSION['mensaje'] = "Cantidad inválida.";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    // Buscar producto en base de datos
    $query = "SELECT id, nombre, descripcion, precio FROM productos WHERE id = $id LIMIT 1";
    $resultado = mysqli_query($conn, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $producto = mysqli_fetch_assoc($resultado);

        // Cargar carrito
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $mi_carrito = $_SESSION['carrito'];
        $producto_encontrado = false;

        foreach ($mi_carrito as $index => $item) {
            if ($item['id'] == $producto['id']) {
                $mi_carrito[$index]['cantidad'] += $cantidad;
                $producto_encontrado = true;
                break;
            }
        }

        if (!$producto_encontrado) {
            $mi_carrito[] = [
                "id" => $producto['id'],
                "producto" => $producto['nombre'],
                "descripcion" => $producto['descripcion'],
                "precio" => $producto['precio'],
                "cantidad" => $cantidad
            ];
        }

        $_SESSION['carrito'] = $mi_carrito;
        $_SESSION['mensaje'] = "Producto agregado al pedido.";
    } else {
        $_SESSION['mensaje'] = "Producto no encontrado.";
    }

    mysqli_close($conn);
} else {
    $_SESSION['mensaje'] = "Datos incompletos.";
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
