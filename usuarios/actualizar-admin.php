<?php
session_start();
require("../includes/conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];

    // Escapar datos para evitar inyección SQL
    $nombre = mysqli_real_escape_string($conn, $nombre);
    $apellido = mysqli_real_escape_string($conn, $apellido);
    $correo = mysqli_real_escape_string($conn, $correo);
    $telefono = mysqli_real_escape_string($conn, $telefono);

    $actualizar = "UPDATE usuarios 
                   SET nombre = '$nombre', 
                       apellido = '$apellido', 
                       correo = '$correo', 
                       telefono = '$telefono' 
                   WHERE id = $id";

    if (mysqli_query($conn, $actualizar)) {
        $_SESSION['admin'] = $correo;
        $_SESSION['mensaje'] = "Datos actualizados correctamente";
    } else {
        $_SESSION['mensaje'] = "Error al actualizar los datos";
    }

    header("Location: editar-admin.php");
    exit();
} else {
    $_SESSION['mensaje'] = "Acceso no válido";
    header("Location: editar-admin.php");
    exit();
}
?>
