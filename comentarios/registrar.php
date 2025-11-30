<?php
    session_start();

        if(isset($_POST['calificacion']) && isset($_POST['comentario'])){

            require("../includes/conexion.php");

            $calificacion = $_POST['calificacion'];
            $comentario = $_POST['comentario'];
            $usuario_id = $_SESSION['id'];


            date_default_timezone_set('America/Argentina/Buenos_Aires');
            $fecha = date("Y-m-d");
            $hora = date("H:i:s");

            $query="INSERT INTO comentarios(id_usuario, estrellas, comentario, fecha, hora) VALUES ( $usuario_id, $calificacion, '$comentario', '$fecha', '$hora')";

                        if (mysqli_query($conn,$query)) {
                            $_SESSION['mensaje'] = "Comentario registrado exitosamente";
                            header("Location: index.php");
                            exit();
                        }else{
                            $_SESSION['mensaje'] = "No se pudo registrar el comentario";
                            header("Location: realizar-comentario.php");
                            exit();
                        }

            mysqli_close($conn);

        }else{
            header("Location: /barberia/panel-cliente.php");
            exit();
        }



?>