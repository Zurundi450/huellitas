<?php
$conexion = mysqli_connect("localhost", "root", "", "huellitas");

if($conexion){
    
  //  echo 'conectado';
}else{
    die("Error de conexión: " . mysqli_connect_error());
}
?>