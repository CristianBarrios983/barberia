<?php
    session_start();

    // if(isset($_SESSION['admin'])){

        if(isset($_POST['nombre']) && isset($_POST['direccion']) && isset($_POST['telefono']) && isset($_POST['pagina'])){

            require("../includes/conexion.php");

            $nombre = $_POST['nombre'];
            $direccion = $_POST['direccion'];
            $telefono = $_POST['telefono'];
            $pagina = $_POST['pagina'];

            $queryCheckProveedor = "SELECT * FROM proveedores WHERE nombre = '$nombre'";
            $resultCheckProveedor = mysqli_query($conn, $queryCheckProveedor);

            if(mysqli_num_rows($resultCheckProveedor) > 0){
                //El email ya existe en la base de datos, se muestra el mensaje de error
                $_SESSION['mensaje'] = "El proveedor ya esta registrado";
                header("Location: registrar-proveedor.php");
                exit();
            }else{

                $query="INSERT INTO proveedores(nombre,direccion,telefono,pagina_web) VALUES ('$nombre','$direccion','$telefono','$pagina')";

                        if (mysqli_query($conn,$query)) {
                            $_SESSION['mensaje'] = "Registrado exitosamente";
                            header("Location: index.php");
                            exit();
                        }else{
                            $_SESSION['mensaje'] = "No se pudo registrar";
                            header("Location: registrar-proveedor.php");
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