<?php
session_start();

// if(isset($_SESSION['admin'])){

    if(isset($_POST['id']) && isset($_POST['calificacion']) && isset($_POST['comentario'])){

        require('../includes/conexion.php');

        $id = $_POST['id'];
        $calificacion = $_POST['calificacion'];
        $comentario = $_POST['comentario'];

        $query = "UPDATE comentarios SET estrellas = $calificacion, comentario = '$comentario' WHERE id = $id";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $_SESSION['mensaje'] = "Comentario actualizado correctamente";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['mensaje'] = "No se pudo actualizar el comentario";
            header("Location: index.php");
            exit();
        }

        mysqli_close($conn);

    }else{
        header("Location: /barberia/panel-cliente.php");
        exit();
    }

// }else{
//     header("Location: /barberia/login.php");
//     exit();
// }
?>
