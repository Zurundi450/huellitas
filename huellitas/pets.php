<?php
session_start();

if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}

include('basedatos/conexion.php');

if (!isset($conexion)) {
    die("Error: La variable \$conexion no está definida en el archivo de conexión");
}

$email_usuario = $_SESSION['usuario'];
$id_usuario = null;

$sql_usuario = "SELECT id_usuario FROM usuarios WHERE email = '$email_usuario'";
$result_usuario = mysqli_query($conexion, $sql_usuario);

if (mysqli_num_rows($result_usuario) > 0) {
    $row_usuario = mysqli_fetch_assoc($result_usuario);
    $id_usuario = $row_usuario['id_usuario'];
}

if (isset($_GET['eliminar'])) {
    $id_mascota_eliminar = intval($_GET['eliminar']);
    
    $sql_verificar = "SELECT id_mascota FROM mascotas WHERE id_mascota = $id_mascota_eliminar AND id_usuario = $id_usuario";
    $result_verificar = mysqli_query($conexion, $sql_verificar);
    
    if (mysqli_num_rows($result_verificar) > 0) {
 
        $sql_eliminar = "DELETE FROM mascotas WHERE id_mascota = $id_mascota_eliminar";
        if (mysqli_query($conexion, $sql_eliminar)) {
            header("location: pets.php?success=eliminado");
        } else {
            header("location: pets.php?error=eliminar");
        }
    } else {
        header("location: pets.php?error=no_pertenece");
    }
    exit();
}

$mascotas = array();
if ($id_usuario) {
    $sql_mascotas = "SELECT id_mascota, nombre, edad, especie, raza, color, foto, enfermedad, enfermedad_especificar, LENGTH(foto) as tamano_foto 
                     FROM mascotas 
                     WHERE id_usuario = $id_usuario 
                     ORDER BY nombre";
    $result_mascotas = mysqli_query($conexion, $sql_mascotas);
    
    while ($row = mysqli_fetch_assoc($result_mascotas)) {
        $mascotas[] = $row;
    }
}

$mensaje = '';
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'eliminado') {
        $mensaje = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">Mascota eliminada exitosamente!</div>';
    } else {
        $mensaje = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">Mascota agregada exitosamente!</div>';
    }
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'eliminar') {
        $mensaje = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Error al eliminar la mascota. Intenta nuevamente.</div>';
    } elseif ($_GET['error'] === 'no_pertenece') {
        $mensaje = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">No tienes permisos para eliminar esta mascota.</div>';
    } else {
        $mensaje = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Error al agregar la mascota. Intenta nuevamente.</div>';
    }
}

mysqli_close($conexion);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Mis mascotas - Carnet Mascotas</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .brand-color { --tw-bg-opacity:1; background-color: rgba(59,130,246,var(--tw-bg-opacity)); }
    .card { background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(245,247,255,0.9)); box-shadow: 0 6px 18px rgba(2,6,23,0.08); border-radius: 14px; }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-rose-50 min-h-screen text-slate-800">
<div class="max-w-5xl mx-auto p-6">

<div class="flex items-center justify-between mb-6">
  <a href="dashboard.php" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
      <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
    </svg>
    Volver al inicio
  </a>
  <h1 class="text-2xl font-bold">Mis mascotas</h1>
  <div class="w-24"></div>
</div>

<?php echo $mensaje; ?>

<!-- DEBUG: Información de las mascotas -->
<div style="display: none;">
  <?php foreach ($mascotas as $index => $mascota): ?>
    <!-- Mascota <?php echo $index + 1; ?>: 
         ID: <?php echo $mascota['id_mascota']; ?>, 
         Nombre: <?php echo $mascota['nombre']; ?>, 
         Tamaño foto: <?php echo $mascota['tamano_foto']; ?> bytes,
         Tiene foto: <?php echo ($mascota['tamano_foto'] > 0) ? 'SÍ' : 'NO'; ?> -->
  <?php endforeach; ?>
</div>

<?php if (count($mascotas) > 0): ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php foreach ($mascotas as $mascota): ?>
    <div class="card p-4 hover:shadow-lg transition-shadow duration-300">
      <!-- Imagen de la mascota - VERSIÓN CORREGIDA -->
      <div class="w-full h-40 bg-gray-200 rounded-lg mb-3 overflow-hidden flex items-center justify-center">
        <?php if ($mascota['foto'] && $mascota['tamano_foto'] > 0): ?>
          <img src="data:image/jpeg;base64,<?php echo base64_encode($mascota['foto']); ?>" 
               class="w-full h-full object-cover" 
               alt="<?php echo htmlspecialchars($mascota['nombre']); ?>"
               onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
          <div class="hidden flex-col items-center justify-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-sm">Error al cargar imagen</span>
          </div>
        <?php else: ?>
          <div class="flex flex-col items-center justify-center text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="text-sm">Sin imagen</span>
          </div>
        <?php endif; ?>
      </div>

      <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($mascota['nombre']); ?></h3>
      <p class="text-sm text-slate-500 mb-2">
        <?php 
          echo htmlspecialchars($mascota['especie'] ?? 'Sin especie');
          if ($mascota['raza']) {
            echo " · " . htmlspecialchars($mascota['raza']);
          }
          if ($mascota['edad']) {
            echo " · " . htmlspecialchars($mascota['edad']) . " años";
          }
        ?>
      </p>
      
      <?php if ($mascota['color']): ?>
        <p class="text-xs text-slate-400 mb-2">Color: <?php echo htmlspecialchars($mascota['color']); ?></p>
      <?php endif; ?>
      
      <?php if ($mascota['enfermedad'] && $mascota['enfermedad_especificar']): ?>
        <div class="bg-red-50 border border-red-200 rounded p-2 mb-3">
          <p class="text-xs text-red-700 font-medium">⚠️ Condición especial</p>
          <p class="text-xs text-red-600"><?php echo htmlspecialchars($mascota['enfermedad_especificar']); ?></p>
        </div>
      <?php endif; ?>
      
      <div class="mt-3 flex gap-2">
        <a class="p-2 border rounded-lg text-sm bg-blue-500 text-white hover:bg-blue-600 transition-colors flex-1 text-center" 
           href="pet.html?id=<?php echo $mascota['id_mascota']; ?>">
          Ver detalles
        </a>
        <button onclick="confirmarEliminar(<?php echo $mascota['id_mascota']; ?>, '<?php echo htmlspecialchars($mascota['nombre']); ?>')" 
                class="p-2 border rounded-lg text-sm bg-red-500 text-white hover:bg-red-600 transition-colors flex-1">
          Eliminar
        </button>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php else: ?>
  <div class="text-center py-12">
    <div class="bg-white rounded-lg shadow p-8 max-w-md mx-auto">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
      </svg>
      <h3 class="text-xl font-semibold text-gray-700 mb-2">No tienes mascotas registradas</h3>
      <p class="text-gray-500 mb-4">Comienza agregando tu primera mascota</p>
    </div>
  </div>
<?php endif; ?>

<div class="mt-8 flex justify-center">
  <a href="agregar_mascota.php" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
      <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
    </svg>
    Añadir nueva mascota
  </a>
</div>

</div>

<script>
function confirmarEliminar(idMascota, nombreMascota) {
    if (confirm(`¿Estás seguro de que quieres eliminar a "${nombreMascota}"?\n\nEsta acción no se puede deshacer y también eliminará todas las citas y carnets asociados.`)) {
        window.location.href = `pets.php?eliminar=${idMascota}`;
    }
}
</script>

</body>
</html>