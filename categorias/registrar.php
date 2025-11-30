<?php
    session_start();

    // if(isset($_SESSION['admin'])){

        if(isset($_POST['nombre'])){

            require("../includes/conexion.php");

            $nombre = $_POST['nombre'];

            $queryCheckCategoria = "SELECT * FROM categorias WHERE nombre = '$nombre'";
            $resultCheckCategoria = mysqli_query($conn, $queryCheckCategoria);

            if(mysqli_num_rows($resultCheckCategoria) > 0){
                //El email ya existe en la base de datos, se muestra el mensaje de error
                $_SESSION['mensaje'] = "La categoria ya esta registrado";
                header("Location: registrar-categoria.php");
                exit();
            }else{

                $query="INSERT INTO categorias(nombre) VALUES ('$nombre')";

                        if (mysqli_query($conn,$query)) {
                            $_SESSION['mensaje'] = "Registrado exitosamente";
                            header("Location: index.php");
                            exit();
                        }else{
                            $_SESSION['mensaje'] = "No se pudo registrar";
                            header("Location: registrar-categoria.php");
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