<?php
    session_start();

    // if(isset($_SESSION['admin'])){

        if(isset($_POST['nombre']) && isset($_POST['descripcion']) && isset($_POST['precio']) && isset($_POST['stock']) && isset($_POST['categoria']) && isset($_FILES['imagen'])){

            require("../includes/conexion.php");

            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $stock = $_POST['stock'];
            $categoria = $_POST['categoria'];
            $rutaImagen="";


            $queryCheckProducto = "SELECT * FROM productos WHERE nombre = '$nombre'";
            $resultCheckProducto = mysqli_query($conn, $queryCheckProducto);

            if(mysqli_num_rows($resultCheckProducto) > 0){
                //El email ya existe en la base de datos, se muestra el mensaje de error
                $_SESSION['mensaje'] = "El producto ya esta registrado";
                header("Location: registrar-producto.php");
                exit();
            }else{

                if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                    // Obtiene el nombre de la imagen
                    $nombreImagen = $_FILES['imagen']['name'];

                    // Obtiene la direccion temporal de la imagen
                    $rutaTemporal = $_FILES['imagen']['tmp_name'];
                
                    // Ruta donde se guardará la imagen
                    $carpeta = '../imagenes/';
                    $rutaDestino = $carpeta . $nombreImagen;

                    // Mover la imagen al directorio de destino
                    move_uploaded_file($rutaTemporal, $rutaDestino);
                
                    // Almacenar la ruta en la base de datos
                    $rutaImagen = 'imagenes/'.$nombreImagen;
                }

                $query="INSERT INTO productos(nombre,descripcion,precio,stock,categoria,imagen) VALUES ('$nombre','$descripcion','$precio','$stock',$categoria,'$rutaImagen')";

                        if (mysqli_query($conn,$query)) {
                            $_SESSION['mensaje'] = "Registrado exitosamente";
                            header("Location: index.php");
                            exit();
                        }else{
                            $_SESSION['mensaje'] = "No se pudo registrar";
                            header("Location: registrar-producto.php");
                            exit();
                            //echo 'Se produjo un error'. mysqli_error();
                        }
                    }

            mysqli_close($conn);

        }else{
            header("Location: /barberia/administrador.php");
            exit();
        }

    // }else{
    //     header("Location: /barberia/login.php");
    //     exit();
    // }

?>