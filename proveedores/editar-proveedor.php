<?php
    // Inicia sesión para acceder a la variable $_SESSION
    session_start();

    // Verificar si el usuario ha iniciado sesión como admin
     if (isset($_SESSION['admin'])) {

        if(isset($_GET['id'])){
            $id = $_GET['id'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proveedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- CSS -->
    <link rel="stylesheet" href="../../styles.css">
  </head>
  <body class="bg-secondary-subtle">
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <?php
            require("../includes/conexion.php");
            
            // Consulta para obtener los datos del registro a editar
            $query = "SELECT * FROM proveedores WHERE id = $id;
            ";
            
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) == 1){
                $row = mysqli_fetch_assoc($result);
            
        ?>
        <form action="actualizar.php" method="post" class="border p-3 bg-white needs-validation" style="width: 18rem;" novalidate>
            <h3>Actualizar proveedor</h3>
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
            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
            <div class="mb-3">
                <label for="" class="form-label">Nombre proveedor</label>
                <input type="text" class="form-control" name="nombre" value="<?php echo $row['nombre'] ?>" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Direccion</label>
                <input type="text" class="form-control" name="direccion" value="<?php echo $row['direccion'] ?>" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Telefono</label>
                <input type="text" class="form-control" name="telefono" value="<?php echo $row['telefono'] ?>" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Pagina Web</label>
                <input type="text" class="form-control" name="pagina" value="<?php echo $row['pagina_web'] ?>" required>
                <div class="invalid-feedback">
                    Campo obligatorio
                </div>
            </div>
            <button type="submit" class="btn btn-primary d-block w-100">Actualizar</button>
            <a href="index.php" class="btn btn-danger d-block w-100 mt-1">Volver</a>
        </form>
        <?php
            }else{
                echo "<p>Proveedor no encontrada</p>";
            }

            mysqli_close($conn);
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="../../validation-bootstrap.js"></script>
  </body>
</html>
<?php 
        }else{
            header("Location: /barberia/administrador.php");
            exit();
        }

     }else{
         // El usuario admin no ha iniciado sesión, redirigir a una página de inicio de sesión
         header("Location: ../login.php");
         exit();
     }
?>