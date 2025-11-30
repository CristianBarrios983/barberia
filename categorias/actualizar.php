<?php
session_start();

// if(isset($_SESSION['admin'])){

    if(isset($_POST['id']) && isset($_POST['nombre'])){

        require('../includes/conexion.php');

        $id = $_POST['id'];
        $nombre = $_POST['nombre'];

        $query = "UPDATE categorias SET nombre = '$nombre' WHERE id = $id";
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
        header("Location: /barberia/administrador.php");
        exit();
    }

// }else{
//     header("Location: /barberia/login.php");
//     exit();
// }
?>
