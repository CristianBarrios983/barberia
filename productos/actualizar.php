<?php
session_start();

// if(isset($_SESSION['admin'])){

    if(isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['descripcion']) && isset($_POST['precio']) && isset($_POST['stock']) && isset($_POST['categoria'])){

        require('../includes/conexion.php');


        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $categoria = $_POST['categoria'];

        if(isset($_FILES['imagen']) && ($_FILES['imagen']['size'] > 0)){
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

            $query = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', stock = '$stock', categoria = $categoria, imagen = '$rutaImagen' WHERE id = $id";
            $result = mysqli_query($conn, $query);

            if ($result) {
                $_SESSION['mensaje'] = "Datos actualizados correctamente";
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['mensaje'] = "No se pudo actualizar";
                header("Location: index.php");
                exit();
            }

            mysqli_close($conn);

        }else{
                $query = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', stock = '$stock', categoria = $categoria WHERE id = $id";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    $_SESSION['mensaje'] = "Datos actualizados correctamente";
                    header("Location: index.php");
                    exit();
                } else {
                    $_SESSION['mensaje'] = "No se pudo actualizar";
                    header("Location: index.php");
                    exit();
                }

                mysqli_close($conn);
        }

    }else{
        header("Location: /barberia/administrador.php");
        exit();
    }

// }else{
//     header("Location: /barberia/login.php");
//     exit();
// }
?>
