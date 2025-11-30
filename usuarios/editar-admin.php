<?php
    // Inicia sesión para acceder a la variable $_SESSION
    session_start();

    // Verificar si el usuario ha iniciado sesión como admin
     if (isset($_SESSION['admin'])) {

        if(isset($_SESSION['admin'])){
            $correo = $_SESSION['admin'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis datos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    
  </head>
  <body>
    <?php include('../includes/menu.php'); ?>

    <div class="container my-4">
        <h1>Mis datos</h1>

       


            <!-- Card con formulario de edición -->
            <div class="card mb-4 shadow rounded-4">
            <div class="card-header bg-dark text-white">
                Editar cuenta
            </div>
            <div class="card-body">
                 

                <?php
                    require("../includes/conexion.php");
                    
                    // Consulta para obtener los datos del registro a editar
                    $correo_escapado = mysqli_real_escape_string($conn, $correo);
                    $query = "SELECT id, nombre, apellido, correo, telefono FROM usuarios WHERE correo = '$correo_escapado'";

                    
                    $result = mysqli_query($conn, $query);

                    if(mysqli_num_rows($result) == 1){
                        $row = mysqli_fetch_assoc($result);
                    
                ?>
                <form action="actualizar-admin.php" method="POST">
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

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $row['nombre'] ?? ''; ?>" required>
                </div>

                <!-- Apellido -->
                <div class="mb-3">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo $row['apellido'] ?? ''; ?>" required>
                </div>

                <!-- Correo -->
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?php echo $row['correo'] ?? ''; ?>" required>
                </div>

                <!-- Teléfono -->
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $row['telefono'] ?? ''; ?>">
                </div>


                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Guardar cambios
                </button>
                </form>
                <?php
                }else{
                    echo "<p>Cuenta no encontrada</p>";
                }

                mysqli_close($conn);
            ?>
            </div>
            </div>


       



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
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