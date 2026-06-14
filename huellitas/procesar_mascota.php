<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}

include('basedatos/conexion.php');

// Obtener el ID del usuario logueado
$email_usuario = $_SESSION['usuario'];
$sql_usuario = "SELECT id_usuario FROM usuarios WHERE email = '$email_usuario'";
$result_usuario = mysqli_query($conexion, $sql_usuario);
$id_usuario = mysqli_fetch_assoc($result_usuario)['id_usuario'];

// Procesar los datos del formulario
$nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
$edad = isset($_POST['edad']) ? intval($_POST['edad']) : NULL;
$especie = mysqli_real_escape_string($conexion, $_POST['especie']);
$raza = isset($_POST['raza']) ? mysqli_real_escape_string($conexion, $_POST['raza']) : NULL;
$color = isset($_POST['color']) ? mysqli_real_escape_string($conexion, $_POST['color']) : NULL;
$enfermedad = isset($_POST['enfermedad']) ? 1 : 0;
$enfermedad_especificar = isset($_POST['enfermedad_especificar']) ? mysqli_real_escape_string($conexion, $_POST['enfermedad_especificar']) : NULL;

// Procesar la imagen - VERSIÓN CORREGIDA
$foto = NULL;
$error_imagen = '';

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file_type = $_FILES['foto']['type'];
    $file_size = $_FILES['foto']['size'];
    $file_tmp = $_FILES['foto']['tmp_name'];
    
    // Validar tipo de archivo
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (in_array($file_type, $allowed_types)) {
        // Validar tamaño (máx 2MB)
        if ($file_size <= 2 * 1024 * 1024) {
            // Leer el contenido del archivo
            $foto_content = file_get_contents($file_tmp);
            if ($foto_content !== false) {
                $foto = $foto_content;
            } else {
                $error_imagen = 'No se pudo leer el archivo de imagen';
            }
        } else {
            $error_imagen = 'La imagen es demasiado grande (máximo 2MB)';
        }
    } else {
        $error_imagen = 'Formato de imagen no permitido. Use JPG, PNG o GIF';
    }
} elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    $error_imagen = 'Error al subir la imagen: código ' . $_FILES['foto']['error'];
}

// Si hay error con la imagen pero el usuario intentó subir una, mostrar error
if ($error_imagen && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    header("location: agregar_mascota.php?error=" . urlencode($error_imagen));
    exit();
}

// Insertar en la base de datos - VERSIÓN CORREGIDA PARA BLOB
if ($foto) {
    // Usar consulta preparada para datos BLOB
    $sql = "INSERT INTO mascotas (id_usuario, foto, nombre, edad, raza, color, especie, enfermedad, enfermedad_especificar) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conexion, $sql);
    
    // Crear una variable para el blob
    $null = NULL;
    
    // Vincular parámetros - importante: usar 'b' para blob
    mysqli_stmt_bind_param($stmt, "ibsisssis", 
        $id_usuario, 
        $null,  // Este será reemplazado por send_long_data
        $nombre, 
        $edad, 
        $raza, 
        $color, 
        $especie, 
        $enfermedad, 
        $enfermedad_especificar
    );
    
    // Enviar datos largos (BLOB)
    mysqli_stmt_send_long_data($stmt, 1, $foto);
    
} else {
    // Si no hay imagen, insertar sin foto
    $sql = "INSERT INTO mascotas (id_usuario, foto, nombre, edad, raza, color, especie, enfermedad, enfermedad_especificar) 
            VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "isisssis", 
        $id_usuario, 
        $nombre, 
        $edad, 
        $raza, 
        $color, 
        $especie, 
        $enfermedad, 
        $enfermedad_especificar
    );
}

// Ejecutar la consulta
if (mysqli_stmt_execute($stmt)) {
    header("location: pets.php?success=1");
} else {
    $error = mysqli_error($conexion);
    header("location: pets.php?error=" . urlencode($error));
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>