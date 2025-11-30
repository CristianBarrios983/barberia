<?php
// variables los datos del servidor
  $servername = "localhost";
  $username = "root";
  $password = "";
  $database ="barberia";

 // establece la base de datos
  $conn = mysqli_connect($servername, $username, $password, $database );

// te valida si se conecto correctamente, sino aperece error
  if(!$conn){
      die("Error al conectar a la base de datos: "  .
      mysqli_connect_error());

  }












?>