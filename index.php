<?php
  session_start();

  //Conexion a la base de datos
        require('includes/conexion.php');

        //Consulta para obtener los datos de los productos
        $queryComentarios = "SELECT comentarios.*,usuarios.nombre, usuarios.apellido FROM comentarios
        INNER JOIN usuarios ON comentarios.id_usuario = usuarios.id WHERE estrellas BETWEEN 4 AND 5 ORDER BY id DESC LIMIT 10";
        $resultComentarios = mysqli_query($conn, $queryComentarios);

      mysqli_close($conn);

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="estilos.css">
    <title>Barberia</title>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Barberia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="#inicio">Inicio</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#sobre-nosotros">Sobre Nosotros</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#productos">Productos</a>
            </li>
            <?php
              if(mysqli_num_rows($resultComentarios) > 0):
            ?>
            <li class="nav-item">
              <a href="#comentarios" class="nav-link">Reseñas</a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
              <a class="nav-link" href="#contactos">Contacto</a>
            </li>
            <div class="nav-item">
              <a href="#"><i class="bi bi-cart text-white fs-3" data-bs-toggle="modal" data-bs-target="#modalCarrito"></i></a>
            </div>
            <?php
                    if(isset($_SESSION['email'])){
                ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="bi bi-person-circle fs-5" style="color: antiquewhite;"></i>
                    </a>
                    <ul class="dropdown-menu rounded-0">
                        <li><a class="dropdown-item" href="#">Cuenta: <span class="badge text-primary"><?php echo $_SESSION['email']; ?></span></a></li>
                        <li><a class="dropdown-item" href="/barberia/panel-cliente.php">Mi cuenta</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/barberia/includes/salir.php">Salir</a></li>
                    </ul>
                <?php 
                    }else{
                ?>
                    <ul class="d-flex gap-2 list-unstyled">
                        <li><a href="/barberia/login-cliente.php" class="nav-link text-warning">Ingrese</a></li>
                        <li><a href="/barberia/registro.php" class="nav-link text-info">Registrese</a></li>
                    </ul>
                <?php
                    }
                ?>
                </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Modal Carrito-->
<div class="modal fade" id="modalCarrito" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Mi carrito</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="contenido-carrito">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="procesar-compra">Procesar compra</button>
      </div>
    </div>
  </div>
</div>

    <!-- Inicio -->
    <section id="inicio" class="vh-100 inicio d-flex justify-content-center align-items-center">
      <div class="row">
        <div class="text-center">
          <p class="display-6 text-white">Bienvenido a</p>
          <h1 class="display-1 text-white fw-bold">Barber Hub</h1>
          <p class="text-white fs-4">Tu tienda de productos de barbería</p>
        </div>
      </div>
    </section>

    <!-- Sobre Nosotros -->
    <section id="sobre-nosotros" class="sobre-nosotros d-flex justify-content-center align-items-center">
      <div class="row">
        <div class="text-center">
          <p class="display-1 my-5">Sobre Nosotros</p>
          <div class="info d-flex">
            <div class="img">
              <img src="imagenes/sobrenosotros.jpg" alt="">
            </div>
            <div class="text d-flex justify-content-center align-items-center flex-column p-2">
              <p>En Barber Hub, nos dedicamos a ofrecer productos de barbería de alta calidad. Desde ceras, aceites, máquinas hasta accesorios profesionales. Todo lo que necesitás para tu cuidado personal o barbería, en un solo lugar.</p>
              <p>Trabajamos con marcas reconocidas y seleccionadas por barberos para asegurarte los mejores resultados.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Productos -->
    <section id="productos" class="productos d-flex justify-content-center align-items-center">
      <div class="row">
        <div class="text-center">
          <p class="display-1 my-5">Nuestros Productos</p>
          <div class="col-4 mb-3">
            <?php 
                    require('includes/conexion.php');

                    $query = "SELECT id, nombre FROM categorias";
                    $result = mysqli_query($conn,$query);
                ?>
                <select id="filtro-categoria" class="form-select" aria-label="Default select example" name="categoria" required>
                    <option value="todos" selected>Todos</option>
                    <?php
                         while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <option value="<?php echo $row['nombre']; ?>"><?php echo $row['nombre']; ?></option>
                    <?php endwhile; ?>
                </select>
        </div>
          <div class="d-flex gap-4 justify-content-center flex-wrap mb-5">

            <?php
              //Conexion a la base de datos
              require('includes/conexion.php');

              //Consulta para obtener los datos de los productos
              $query = "SELECT productos.*, categorias.nombre AS nombreCategoria FROM productos
              INNER JOIN categorias ON productos.categoria = categorias.id";
              $result = mysqli_query($conn, $query);

              if(mysqli_num_rows($result) > 0){
            ?>

            <?php
             while($row = mysqli_fetch_assoc($result)):
            ?>

            <!-- Producto 1 -->
            <div id="producto" class="card <?php echo $row['nombreCategoria'] ?>" style="width: 18rem;">
              <img src="<?php echo '/barberia/'.$row['imagen'] ?>" class="card-img-top" alt="Cera">
              <div class="card-body">
                <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
                <p class="card-text text-success fw-bold"><?php echo $row['precio']; ?></p>
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalDetalleProducto<?php echo $row['id']; ?>">Ver más</button>
                <button class="btn btn-dark agregar-al-carrito" data-id="<?php echo $row['id']; ?>" data-nombre="<?php echo $row['nombre']; ?>" data-precio="<?php echo $row['precio']; ?>">+</button>
              </div>
            </div>

            <!-- Modal Detalle Producto-->
            <div class="modal fade" id="modalDetalleProducto<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detalles</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-6">
                        <img src="<?php echo '/barberia/'.$row['imagen'] ?>" alt="">
                      </div>
                      <div class="col-md-6">
                        <h6>Nombre:</h6>
                        <p><?php echo $row['nombre']; ?></p>
                        <h6>Descripcion:</h6>
                        <p><?php echo $row['descripcion']; ?></p>
                        <h6>Precio:</h6>
                        <p><?php echo $row['precio']; ?></p>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>

                  <?php endwhile; ?>

            <?php
                } else {
                    // No hay registros, mostrar el mensaje
                    echo '<p class="text-center fs-4">No hay productos.</p>';
                }
            
            // Cerrar la conexión a la base de datos
            mysqli_close($conn);
            ?>

          </div>
        </div>
      </div>
    </section>

    <!-- Reseñas -->
     <?php
        if(mysqli_num_rows($resultComentarios) > 0):
      ?>
    <div id="comentarios">
      <div class="row">
        <div class="text-center">
          <p class="display-1 my-5">Nuestras Mejores Reseñas</p>
          <div class="d-flex gap-4 justify-content-center flex-wrap mb-5">

              <?php
              while($comentario = mysqli_fetch_assoc($resultComentarios)):
              ?>
                <div class="card mb-3">
                  <div class="card-body">
                    <h5 class="card-title"><?php echo $comentario['nombre']." ".$comentario['apellido'] ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted">Calificacion: <span class="text-warning">
                      <?php for($i = 0; $i < $comentario['estrellas']; $i++): ?>
                        ★
                      <?php endfor; ?>
                    </span>
                    </h6>
                    <p class="card-text"><?php echo $comentario['comentario'] ?></p>
                    <div class="text-muted small">Publicado el <?php echo $comentario['fecha'] ?></div>
                  </div>
                </div>
              <?php endwhile; ?>

            
          </div>
        </div>
      </div>
    </div>
    <?php
      endif;
    ?>

    <!-- Contactos -->
    <section id="contactos" class="contactos d-flex justify-content-center align-items-center">
      <div class="row">
        <div class="text-center">
          <p class="display-1 my-5">Contacto</p>
          <div class="mapa mb-5">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12042.384394921964!2d-58.233992559772425!3d-26.189445894439956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x945caf3abaf4701b%3A0xdb92348ca5b77418!2sAtu%20Estilo!5e0!3m2!1ses!2sar!4v1753197696630!5m2!1ses!2sar" width="1200" height="600" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark py-3">
      <div class="d-flex gap-3 justify-content-center">
        <a href="https://www.instagram.com/" target="_blank"><i class="bi bi-instagram text-white fs-3"></i></a>
        <a href="" target="_blank"><i class="bi bi-whatsapp text-white fs-3"></i></a>
        <a href="" target="_blank"><i class="bi bi-tiktok text-white fs-3"></i></a>
      </div>
    </footer>

    <!-- JS de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script para el carrito -->
     <script src="carrito.js"></script>
     <script src="filtro.js"></script>
  </body>
</html>
