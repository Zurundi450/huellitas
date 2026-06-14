<?php
include '../basedatos/conexion.php';
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['email'];
    $contrasena = $_POST['password'];
    
    // Validar que no estén vacíos
    if(empty($correo) || empty($contrasena)){
        echo '<script>alert("Por favor llene todos los campos"); window.location="../index.html";</script>';
        exit();
    }

    // Buscar usuario en la base de datos
    $validar_login = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$correo' AND password='$contrasena'");
    
    if(mysqli_num_rows($validar_login) > 0){
        $usuario = mysqli_fetch_assoc($validar_login);
        $_SESSION['usuario'] = $correo;
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        header("location: ../dashboard.php");
        exit;
    } else {
        echo '<script>alert("Usuario o contraseña incorrectos, por favor verifique los datos"); window.location="../index.html";</script>';
        exit;
    }
} else {
    echo '<script>alert("Método no permitido"); window.location="../index.html";</script>';
    exit;
}
?>