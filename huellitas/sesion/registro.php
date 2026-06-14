<?php 
include '../basedatos/conexion.php';

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validaciones básicas
    if(empty($nombre) || empty($email) || empty($password)){
        echo '<script>alert("Por favor llene todos los campos obligatorios"); window.location="../register.html";</script>';
        exit();
    }

    if (strpos($email, '@gmail') === false && strpos($email, '@outlook') === false && strpos($email, '@utfv.edu.mx') === false) {
        echo '<script>alert("Por favor, utiliza un correo de un proveedor válido"); window.location="../register.html";</script>';
        exit();
    }
    
    // Verificar si el correo ya existe
    $verificar_email = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");
    
    if(mysqli_num_rows($verificar_email) > 0){
        echo '<script>alert("Este correo ya está registrado, intenta con otro diferente"); window.location="../register.html";</script>';
        exit();
    }

    $query = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$password')";
    
    $ejecutar = mysqli_query($conexion, $query);

    if($ejecutar){
        echo '<script>alert("Usuario registrado exitosamente"); window.location="../index.html";</script>';
    } else {
        echo '<script>alert("Error al registrar usuario: ' . mysqli_error($conexion) . '"); window.location="../register.html";</script>';
    }
} else {
    echo '<script>alert("Método no permitido"); window.location="../register.html";</script>';
}

mysqli_close($conexion);
?>