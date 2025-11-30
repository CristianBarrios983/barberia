<?php
    session_start();

    // if (isset($_SESSION['admin'])) {

        if(isset($_GET['id'])){

            require('../includes/conexion.php');

            // ID de la categoria que deseamos eliminar
            $id = $_GET['id'];

            // Consulta para eliminar categoria
            $query = "DELETE FROM categorias WHERE id = $id";

            // Ejecutar la consulta
            if (mysqli_query($conn, $query)) {
                $_SESSION['mensaje'] = "Se ha eliminado satisfactoriamente";
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['mensaje'] = "Error al eliminar";
                header("Location: index.php");
                exit();
            }

            // Cerrar la conexión
            mysqli_close($conn);

        }else{
            header("Location: /barberia/administrador.php");
            exit();
        }

    // }else{
    //     // El usuario admin no ha iniciado sesión, redirigir a una página de inicio de sesión
    //     header("Location: /barberia/login.php");
    //     exit();
    // }
?>