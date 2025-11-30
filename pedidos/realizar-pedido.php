<?php
    session_start();

    // Verificar si el usuario ha iniciado sesión como admin
    if (isset($_SESSION['admin'])) {
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedidos de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  </head>
  <body>
    <?php include('../includes/menu.php'); ?>

    <div class="container my-4">
        <h1>Realizar pedidos</h1>

        <div class="row justify-content-center">
            <div class="col-md-10">

                <form action="confirmar-pedido.php" method="post" class="border p-3 bg-white needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="metodo" class="form-label">Metodo de Pago</label>
                        <select name="metodo" id="" class="form-control">
                            <option value="" selected disabled>Seleccione un metodo de pago</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="transferencia">Transferencia bancaria</option>
                            <option value="tarjeta">Tarjeta Debito/Credito</option>
                        </select>
                        <div class="invalid-feedback">
                            Campo obligatorio
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="proveedor" class="form-label">Proveedor</label>
                        <?php 
                            require('../includes/conexion.php');

                            $queryProveedores = "SELECT id, nombre FROM proveedores";
                            $resultProveedores = mysqli_query($conn,$queryProveedores);
                        ?>
                        <select class="form-select" aria-label="Default select example" name="proveedor" required>
                            <option value="" disabled selected>Seleccione una proveedor</option>
                            <?php
                                while($proveedor = mysqli_fetch_assoc($resultProveedores)):
                            ?>
                            <option value="<?php echo $proveedor['id']; ?>"><?php echo $proveedor['nombre']; ?></option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">
                            Seleccione un proveedor
                        </div>
                    </div>
                    <div class="mb-3">
                        <a href="vaciar.php" class="btn btn-danger">Vaciar productos</a>
                        <input type="submit" class="btn btn-success" value="Confirmar Pedido">
                    </div>
                </form>
                <?php
                    require('../includes/conexion.php');

                    $query = "SELECT productos.id, productos.nombre, productos.descripcion, productos.precio, productos.stock, categorias.nombre as cat_name 
                            FROM productos 
                            INNER JOIN categorias ON productos.categoria = categorias.id";
                    $result = mysqli_query($conn, $query);

                    if(mysqli_num_rows($result) > 0):
                ?>
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Pedir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <form action="agregar.php" method="POST">
                                <td><?= $row['nombre']; ?></td>
                                <td><?= $row['descripcion']; ?></td>
                                <td class="text-success">$<?= $row['precio']; ?></td>
                                <td><?= $row['stock']; ?></td>
                                <td><?= $row['cat_name'] ?: 'Sin categoría'; ?></td>
                                <td>
                                    <input type="number" name="cantidad" class="form-control" min="1" max="<?= $row['stock']; ?>" required>
                                </td>
                                <td>
                                    <input type="hidden" name="producto_id" value="<?= $row['id']; ?>">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-cart-plus"></i> Pedir
                                    </button>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
            <p>No hay productos disponibles.</p>
        <?php endif; ?>
        <?php mysqli_close($conn); ?>

        <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
        <hr>
        <div class="mt-5">
            <h2>Resumen del Pedido</h2>
            <table class="table table-striped text-center">
            <thead class="table-secondary">
                <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
                <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $total = 0;
                    foreach ($_SESSION['carrito'] as $index => $item):
                        $subtotal = $item['precio'] * $item['cantidad'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= $item['producto']; ?></td>
                        <td><?= $item['cantidad']; ?></td>
                        <td>$<?= number_format($item['precio'], 2); ?></td>
                        <td>$<?= number_format($subtotal, 2); ?></td>
                        <td>
                            <form action="eliminar-producto.php" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $index; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

            </tbody>
            <tfoot>
                <tr class="table-dark">
                <th colspan="4">Total</th>
                <th>$<?= number_format($total, 2); ?></th>
                </tr>
            </tfoot>
            </table>

            <div class="d-flex gap-3 mt-3">
            <!-- <a href="confirmar-pedido.php" class="btn btn-success">Confirmar Pedido</a> -->
            </div>
        </div>
        <?php else: ?>
        <p class="text-muted mt-5">No hay productos agregados todavía.</p>
        <?php endif; ?>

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