<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}

include('basedatos/conexion.php');

// Obtener una mascota con imagen
$email_usuario = $_SESSION['usuario'];
$sql = "SELECT m.id_mascota, m.nombre, m.foto, LENGTH(m.foto) as tamaño 
        FROM mascotas m 
        JOIN usuarios u ON m.id_usuario = u.id_usuario 
        WHERE u.email = '$email_usuario' AND LENGTH(m.foto) > 0 
        LIMIT 1";
$result = mysqli_query($conexion, $sql);
$mascota = mysqli_fetch_assoc($result);

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Imagen</title>
</head>
<body>
    <h1>Test de Imagen de Mascota</h1>
    
    <?php if ($mascota): ?>
        <h2>Mascota: <?php echo $mascota['nombre']; ?></h2>
        <p>ID: <?php echo $mascota['id_mascota']; ?></p>
        <p>Tamaño de la imagen: <?php echo $mascota['tamaño']; ?> bytes</p>
        
        <h3>Intento 1: Imagen directa</h3>
        <?php if ($mascota['foto']): ?>
            <img src="data:image/jpeg;base64,<?php echo base64_encode($mascota['foto']); ?>" 
                 width="200" 
                 alt="<?php echo $mascota['nombre']; ?>">
            <p>✓ Imagen cargada con data URI</p>
        <?php else: ?>
            <p>✗ No hay datos de imagen</p>
        <?php endif; ?>
        
        <h3>Intento 2: Ver datos base64</h3>
        <textarea rows="5" cols="50">
<?php echo base64_encode($mascota['foto']); ?>
        </textarea>
        
    <?php else: ?>
        <p>No se encontraron mascotas con imágenes.</p>
        <p>Posibles problemas:</p>
        <ul>
            <li>Las imágenes no se están subiendo correctamente</li>
            <li>No hay mascotas con imágenes</li>
            <li>El campo 'foto' está vacío o es NULL</li>
        </ul>
    <?php endif; ?>
    
    <br>
    <a href="pets.php">Volver a mascotas</a>
</body>
</html>