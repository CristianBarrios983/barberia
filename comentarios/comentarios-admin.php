<?php
session_start();

// Verificar si el usuario ha iniciado sesión
    if (isset($_SESSION['admin'])) {
      
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reseñas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<?php include("../includes/menu.php"); ?>

<div class="container mt-4">
  <h1 class="mb-4">Reseñas de clientes</h1>
  <!-- <div class="d-flex justify-content-start mb-3">
        <a href="realizar-comentario.php" class="btn btn-primary">Dejar Comentario</a>
  </div> -->


  <div class="row d-flex gap-3 flew-wrap">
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

            <?php
              //Conexion a la base de datos
              require('../includes/conexion.php');

              $usuario_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;


              //Consulta para obtener los datos de los productos
              $query = "SELECT comentarios.*, usuarios.nombre, usuarios.apellido FROM comentarios
                        INNER JOIN usuarios ON comentarios.id_usuario = usuarios.id ORDER BY id DESC";
              $result = mysqli_query($conn, $query);

              if(mysqli_num_rows($result) > 0){
            ?>

            <?php
             while($row = mysqli_fetch_assoc($result)):
            ?>
            <!-- Producto 1 -->
            <div class="card" style="width: 18rem;">
              <div class="card-body">
                <h5 class="card-title text-warning"><?php echo $row['estrellas']." "."estrellas" ?></h5>
                <p class="card-text fw-bold"><?php echo $row['comentario']; ?></p>
                <p class="card-text">Fecha: <?php echo $row['fecha']; ?></p>
                <p class="card-text">Hora: <?php echo $row['hora']; ?></p>
                <p class="card-text">Usuario: <?php echo $row['nombre']." ".$row['apellido']; ?></p>
                <!-- <a href="editar-comentario.php?id=<?php echo $row['id']; ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
                <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"><i class="bi bi-trash3"></i></a> -->
              </div>
            </div>

        

                  <?php endwhile; ?>

            <?php
                } else {
                    // No hay registros, mostrar el mensaje
                    echo '<p class="text-center fs-5">Todavia no hay comentarios.</p>';
                }
            
            // Cerrar la conexión a la base de datos
            mysqli_close($conn);
            ?>

        </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
    }else{
        // El usuario no ha iniciado sesión, redirigir a una página de inicio de sesión
        header("Location: ../login.php");
        exit();
    }
?>
