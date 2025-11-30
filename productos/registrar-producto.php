<?php
    session_start();

    // Verificar si el usuario ha iniciado sesión como admin
    if (isset($_SESSION['admin'])) {
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  </head>
  <body class="bg-secondary-subtle">
    <div class="container d-flex justify-content-center align-items-center">
        <form action="registrar.php" method="post" class="border p-3 bg-white needs-validation m-4" enctype="multipart/form-data" style="width: 18rem;" novalidate>
            <h3>Registrar producto</h3>
            <?php
            // Verificar si hay un mensaje almacenado en la variable de sesión
            if (isset($_SESSION['mensaje'])) {
                $mensaje = $_SESSION['mensaje'];
                // Eliminar el mensaje de la variable de sesión para que no se muestre nuevamente
                unset($_SESSION['mensaje']);
            }
            ?>
            <?php if (isset($mensaje)) : ?>
                <div class="alert alert-dark" role="alert">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="" class="form-label">Nombre producto</label>
                <input type="text" class="form-control" name="nombre" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Descripcion</label>
                <input type="text" class="form-control" name="descripcion" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Precio</label>
                <input type="number" class="form-control" name="precio" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Stock</label>
                <input type="number" class="form-control" name="stock" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>

            <div class="mb-3">
                <label for="categoria" class="form-label">Categoria</label>
                <?php 
                    require('../includes/conexion.php');

                    $query = "SELECT id, nombre FROM categorias";
                    $result = mysqli_query($conn,$query);
                ?>
                <select class="form-select" aria-label="Default select example" name="categoria" required>
                    <option value="" disabled selected>Seleccione una categoria</option>
                    <?php
                         while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>
                <div class="invalid-feedback">
                    Seleccione una categoria
                </div>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Seleccione una imagen</label>
                <input type="file" class="form-control" name="imagen" required>
                <div class="invalid-feedback">
                    Seleccione una imagen
                </div>
            </div>
            <button type="submit" class="btn btn-primary d-block w-100 ">Registrar</button>
            <a href="index.php" class="btn btn-danger d-block w-100  mt-1">Volver</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="../../validation-bootstrap.js"></script>
  </body>
</html>


<?php 
    }else{
        // El usuario admin no ha iniciado sesión, redirigir a una página de inicio de sesión
        header("Location: ../login.php");
        exit();
    }
?>