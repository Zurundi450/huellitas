<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard - Carnet Mascotas</title>
      <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .brand-color { --tw-bg-opacity:1; background-color: rgba(59,130,246,var(--tw-bg-opacity)); }
    .card { background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(245,247,255,0.9)); box-shadow: 0 6px 18px rgba(2,6,23,0.08); border-radius: 14px; }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-rose-50 min-h-screen text-slate-800">
<div class="max-w-5xl mx-auto p-6">

<?php
session_start();

if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}

// Incluir archivo de conexión
include('basedatos/conexion.php');

// Verificar si $conexion existe después de incluir el archivo
if (!isset($conexion)) {
    die("Error: La variable \$conexion no está definida en el archivo de conexión");
}

// Obtener el ID del usuario logueado
$email_usuario = $_SESSION['usuario'];
$id_usuario = null;

// Buscar el ID del usuario
$sql_usuario = "SELECT id_usuario FROM usuarios WHERE email = '$email_usuario'";
$result_usuario = mysqli_query($conexion, $sql_usuario);

if (mysqli_num_rows($result_usuario) > 0) {
    $row_usuario = mysqli_fetch_assoc($result_usuario);
    $id_usuario = $row_usuario['id_usuario'];
}

// Obtener las mascotas del usuario
$mascotas = array();
if ($id_usuario) {
    $sql_mascotas = "SELECT id_mascota, nombre, edad, especie, raza, foto FROM mascotas WHERE id_usuario = $id_usuario";
    $result_mascotas = mysqli_query($conexion, $sql_mascotas);
    
    while ($row = mysqli_fetch_assoc($result_mascotas)) {
        $mascotas[] = $row;
    }
}

// Obtener las próximas citas - CON FILTRO DE FECHA FUTURA
$citas = array();
if ($id_usuario && !empty($mascotas)) {
    // Crear lista de IDs de mascotas
    $ids_mascotas = array();
    foreach ($mascotas as $mascota) {
        $ids_mascotas[] = $mascota['id_mascota'];
    }
    
    $lista_ids = implode(',', $ids_mascotas);
    
    // SOLUCIÓN: MOSTRAR CITAS FUTURAS (fecha mayor o igual a hoy)
    $sql_citas = "SELECT c.id_cita, c.tipo_atencion, c.fecha, c.hora, m.nombre as nombre_mascota 
                  FROM citas c 
                  JOIN mascotas m ON c.id_mascota = m.id_mascota 
                  WHERE c.id_mascota IN ($lista_ids) AND c.fecha >= CURDATE() 
                  ORDER BY c.fecha, c.hora 
                  LIMIT 5";
    
    $result_citas = mysqli_query($conexion, $sql_citas);
    
    if ($result_citas) {
        while ($row = mysqli_fetch_assoc($result_citas)) {
            $citas[] = $row;
        }
    }
}

mysqli_close($conexion);
?>

<div class="flex items-center justify-between mb-6">
  <div class="flex items-center gap-4">
    <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&s=6b8b6b1b2d8f8c6c1b2b3c4d5e6f7a8b" alt="logo" class="w-16 h-16 rounded-full object-cover" />
    <div>
      <h2 class="text-xl font-bold">Hola, <?php echo $_SESSION['usuario']; ?> 👋</h2>
      <p class="text-sm text-slate-600">Tus mascotas y próximas atenciones</p>
    </div>
  </div>
  <div class="flex items-center gap-4">
    <a href="carnet.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
      📋 Carnets
    </a>
    <a href="sesion/cerrarsesion.php" class="text-sm text-red-500">Cerrar sesión</a>
  </div>
</div>

<div class="grid grid-cols-3 gap-6">
  <div class="col-span-2 card p-6">
    <h3 class="font-semibold mb-4">Próximas citas</h3>
    <ul class="space-y-3">
      <?php if (count($citas) > 0): ?>
        <?php foreach ($citas as $cita): ?>
          <li class="p-3 rounded-lg border flex items-center justify-between">
            <div>
              <div class="text-sm font-medium"><?php echo htmlspecialchars($cita['tipo_atencion']); ?> - <?php echo htmlspecialchars($cita['nombre_mascota']); ?></div>
              <div class="text-xs text-slate-500">
                <?php 
                  $fecha = date('d M Y', strtotime($cita['fecha']));
                  $hora = date('h:i A', strtotime($cita['hora']));
                  echo $fecha . " — " . $hora;
                ?>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      <?php else: ?>
        <li class="p-3 rounded-lg border text-center text-slate-500">
          No tienes citas programadas
        </li>
      <?php endif; ?>
    </ul>
  </div>

  <div class="card p-6">
    <h3 class="font-semibold mb-3">Mis mascotas</h3>
    <div class="space-y-3">
      <?php if (count($mascotas) > 0): ?>
        <?php foreach ($mascotas as $mascota): ?>
          <a href="pet.html?id=<?php echo $mascota['id_mascota']; ?>" class="flex items-center gap-3 p-2 rounded-lg border hover:shadow">
            <?php if ($mascota['foto']): ?>
              <img src="data:image/jpeg;base64,<?php echo base64_encode($mascota['foto']); ?>" class="w-12 h-12 rounded-full object-cover" alt="<?php echo htmlspecialchars($mascota['nombre']); ?>" />
            <?php else: ?>
              <img src="https://images.unsplash.com/photo-1517423440428-a5a00ad493e8?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=1234567890abcdef1234567890abcdef" class="w-12 h-12 rounded-full object-cover" alt="Imagen por defecto" />
            <?php endif; ?>
            <div>
              <div class="font-medium"><?php echo htmlspecialchars($mascota['nombre']); ?></div>
              <div class="text-xs text-slate-500">
                <?php 
                  echo htmlspecialchars($mascota['especie'] ?? 'Sin especie');
                  if ($mascota['edad']) {
                    echo " · " . htmlspecialchars($mascota['edad']) . " años";
                  }
                ?>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="text-center text-slate-500 py-4">
          No tienes mascotas registradas
        </div>
      <?php endif; ?>
      <a href="pets.php" class="text-sm text-blue-600 block text-center">Ver todas mis mascotas</a>
    </div>
  </div>
</div>

</div>
</body>
</html>