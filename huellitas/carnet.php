<?php
session_start();
include 'basedatos/conexion.php';

if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_registro'])) {
    $id_eliminar = intval($_POST['eliminar_registro']);
    mysqli_query($conexion, "DELETE FROM carnet WHERE id_carnet = '$id_eliminar'");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_vacuna'])) {
    $id_mascota = $_POST['id_mascota'];
    $fecha_vacuna = $_POST['fecha_vacuna'];
    $vacuna = trim($_POST['vacuna']);
    $peso = $_POST['peso'];
    
    if(!empty($id_mascota) && !empty($fecha_vacuna) && !empty($vacuna)) {
        $query = "INSERT INTO carnet (id_mascota, nombre, fecha_vacuna, vacuna, peso) 
                 VALUES ('$id_mascota', (SELECT nombre FROM mascotas WHERE id_mascota = '$id_mascota'), '$fecha_vacuna', '$vacuna', '$peso')";
        mysqli_query($conexion, $query);
        
        // Redirigir para evitar reenvío del formulario
        header("Location: ".$_SERVER['PHP_SELF']."?id_mascota=".$id_mascota);
        exit();
    }
}

$mascotas_query = mysqli_query($conexion, "SELECT * FROM mascotas WHERE id_usuario = '$id_usuario'");
$mascotas = [];
while($mascota = mysqli_fetch_assoc($mascotas_query)) {
    $mascotas[] = $mascota;
}

$carnet_registros = [];
$mascota_id = "";
$mascota_nombre = "";

if(isset($_POST['id_mascota']) && !empty($_POST['id_mascota'])) {
    $mascota_id = $_POST['id_mascota'];
} elseif(isset($_GET['id_mascota']) && !empty($_GET['id_mascota'])) {
    $mascota_id = $_GET['id_mascota'];
}

if(!empty($mascota_id)) {
    $carnet_query = mysqli_query($conexion, "SELECT * FROM carnet WHERE id_mascota = '$mascota_id' ORDER BY fecha_vacuna DESC");
    while($registro = mysqli_fetch_assoc($carnet_query)) {
        $carnet_registros[] = $registro;
    }

    $mascota_info = mysqli_query($conexion, "SELECT nombre FROM mascotas WHERE id_mascota = '$mascota_id'");
    if($mascota_info && mysqli_num_rows($mascota_info) > 0) {
        $mascota_data = mysqli_fetch_assoc($mascota_info);
        $mascota_nombre = $mascota_data['nombre'];
    }
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Carnet digital - Mascotas</title>
  <style>
    :root{
      --purple:#7aaed8;
      --light:#f9f7ff;
      --muted:#6b6b6b;
      --card-bg:#fff;
      --border:#e6e1f6;
    }
    *{box-sizing:border-box;font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif}
    body{margin:20px;background: linear-gradient(180deg,#fbf9ff 0%,#fff 100%);color:#222;}
    .container{max-width:1100px;margin:0 auto;position: relative;}
    header{text-align:center;margin-bottom:16px;position: relative;}
    .header-content {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      position: relative;
    }
    .logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }
    .header-text {
      display: flex;
      flex-direction: column;
      align-items: center;
      position: relative;
    }
    header h3{margin:0;font-size:50px;color:var(--purple);}
    header p{margin:6px 0 0;color:var(--muted);font-size:14px}
    .controls{display:flex;gap:12px;align-items:end;margin-bottom:20px;flex-wrap:wrap;}
    .control-group{background:var(--card-bg);border:1px solid var(--border);padding:10px;border-radius:8px;}
    label{display:block;font-size:13px;margin-bottom:6px;color:var(--muted)}
    select, input[type="text"], input[type="date"], input[type="number"]{
      width:220px;padding:8px;border-radius:6px;border:1px solid #ddd;outline:none;font-size:14px;
    }
    .small{width:140px}
    .btn{display:inline-block;padding:9px 12px;border-radius:8px;border:none;
      background:var(--purple);color:white;font-weight:600;cursor:pointer;margin:2px;}
    .btn-pdf { background: #28a745; }
    .btn-delete { background: #dc3545; font-size:12px; padding:6px 10px;}
    .btn:active{transform:translateY(1px)}
    .cards{display:grid;grid-template-columns: repeat(auto-fit,minmax(300px,1fr));gap:18px;align-items:start;}
    .card{background:var(--card-bg);border-radius:12px;padding:14px;box-shadow:0 2px 6px rgba(0,0,0,0.03);border:1px solid var(--border);}
    .card-header{display:flex;gap:10px;align-items:center;margin-bottom:10px;justify-content:space-between;}
    .card-title{font-family:"Comic Sans MS","Segoe UI",sans-serif;font-size:20px;color:var(--purple);margin:0;}
    .table-wrap{border-radius:8px;overflow:hidden;border:1px solid #ece8fb;margin-top:8px;}
    table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:14px;}
    thead th{background:var(--purple);color:white;padding:10px;font-weight:700;text-align:left;font-size:13px;}
    tbody td{padding:10px;border-top:1px solid #f1ecff;vertical-align:middle;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    tbody tr:nth-child(odd){background:var(--light)}
    .empty{padding:12px;color:var(--muted);text-align:center;}
    .nav-buttons {
      display: flex;
      gap: 10px;
      margin-top: 8px;
      flex-wrap: wrap;
    }
    .header-top-right {
      position: absolute;
      top: 10px;
      right: 0;
      z-index: 1000; 
    }
    .text-link {
      color: #6c757d;
      text-decoration: none;
      font-weight: 500;
      font-size: 14px;
      padding: 8px 12px;
      border-radius: 6px;
      transition: all 0.3s ease;
      position: relative;
      z-index: 1001; 
    }
    .text-link:hover {
      color: #495057;
      background-color: #f8f9fa;
      text-decoration: underline;
    }
    @media (max-width:520px){
      .header-content {
        flex-direction: column;
        text-align: center;
      }
      .header-top-right {
        position: static;
        margin-top: 10px;
        align-self: flex-end;
      }
      .controls{flex-direction:column;align-items:stretch}
      select,input{width:100%}
      .control-group{width:100%}
      .nav-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
<div class="container">
  <header>
    <div class="header-top-right">
      <a href="dashboard.php" class="text-link">
        Inicio
      </a>
    </div>
    <div class="header-content">
      <img src="Logo.jpg" alt="Logo Huellitas" class="logo">
      <div class="header-text">
        <h3>Carnet Huellitas 🐾</h3>
        <p>Selecciona la mascota registrada y agrega entradas para vacunación.</p>
      </div>
    </div>
  </header>

  <form method="POST" class="controls">
    <div class="control-group">
      <label for="petSelect">Nombre de la mascota</label>
      <select id="petSelect" name="id_mascota" onchange="this.form.submit()">
        <option value="">Seleccionar mascota</option>
        <?php foreach($mascotas as $mascota): ?>
          <option value="<?php echo $mascota['id_mascota']; ?>" <?php echo ($mascota['id_mascota'] == $mascota_id) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($mascota['nombre']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="nav-buttons">
        <a href="agregar_mascota.html" class="btn" style="text-decoration:none;text-align:center;">
          Agregar Nueva Mascota
        </a>
      </div>
    </div>
  </form>

  <?php if(!empty($mascota_id)): ?>
  <form method="POST" class="controls">
    <input type="hidden" name="id_mascota" value="<?php echo htmlspecialchars($mascota_id); ?>">
    <div class="control-group">
      <label for="dateInput">Fecha</label>
      <input id="dateInput" name="fecha_vacuna" type="date" required />
    </div>
    <div class="control-group">
      <label for="vacInput">Vacuna</label>
      <input id="vacInput" name="vacuna" type="text" placeholder="Nombre de la vacuna" required />
    </div>
    <div class="control-group">
      <label for="pesoInput">Peso (kg)</label>
      <input id="pesoInput" name="peso" class="small" type="number" step="0.1" placeholder="kg" />
    </div>
    <div class="control-group">
      <button type="submit" name="agregar_vacuna" class="btn">Agregar Vacuna</button>
    </div>
  </form>
  <?php else: ?>
    <div style="text-align: center; padding: 20px; color: var(--muted);">
       Por favor, selecciona una mascota para agregar vacunas.
    </div>
  <?php endif; ?>

  <!-- Tabla del carnet -->
  <div class="card">
    <div class="card-header">
      <h2 class="card-title">Carnet de<br><span style="font-size:16px">Vacunación</span></h2>
      <div>
        <?php if(!empty($mascota_id)): ?>
        <button id="downloadPdf" class="btn btn-pdf">📄 Imprimir PDF</button>
        <?php endif; ?>
      </div>
    </div>

    <div class="table-wrap" id="wrapVac">
      <table id="tableVac">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Vacuna</th>
            <th>Peso</th>
          </tr>
        </thead>
        <tbody id="dataTable">
          <?php if(empty($carnet_registros)): ?>
            <tr class="empty"><td colspan="4">No hay registros de vacunación para esta mascota.</td></tr>
          <?php else: ?>
            <?php foreach($carnet_registros as $registro): ?>
              <tr>
                <td><?php echo date('d/m/Y', strtotime($registro['fecha_vacuna'])); ?></td>
                <td><?php echo htmlspecialchars($registro['vacuna']); ?></td>
                <td><?php echo $registro['peso'] ? $registro['peso'] . ' kg' : 'N/A'; ?></td>
                <td>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="id_mascota" value="<?php echo $registro['id_mascota']; ?>">
                    <button type="submit" name="eliminar_registro" value="<?php echo $registro['id_carnet']; ?>" class="btn btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">🗑️</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <footer style="margin-top:16px;color:var(--muted);font-size:13px;text-align:center">
    Los registros se guardan permanentemente en la base de datos al usar el botón "Agregar Vacuna".
  </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.14/jspdf.plugin.autotable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('dateInput').value = today;

  const downloadPdfBtn = document.getElementById('downloadPdf');
  if(downloadPdfBtn) {
    downloadPdfBtn.addEventListener('click', async function () {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF('portrait', 'pt', 'a4');
      
      const logoImg = new Image();
      logoImg.src = 'Logo.jpg';
      
      logoImg.onload = function() {
 
        doc.addImage(logoImg, 'JPEG', 40, 20, 50, 50);
        
        doc.setFontSize(20);
        doc.setTextColor(122,174,216);
        doc.text('CARNET HUELLITAS', doc.internal.pageSize.getWidth() / 2, 50, { align: 'center' });
        
        doc.setFontSize(12);
        doc.setTextColor(0, 0, 0);
        const mascotaSelect = document.getElementById('petSelect');
        const mascotaNombre = mascotaSelect.value ? mascotaSelect.options[mascotaSelect.selectedIndex].text : 'Mascota';
        doc.text(`Mascota: ${mascotaNombre}`, 40, 90);
        doc.text(`Fecha de emisión: ${new Date().toLocaleDateString()}`, 40, 110);
        
        const tableData = [];
        const tableRows = document.querySelectorAll('#dataTable tr:not(.empty)');
        
        tableRows.forEach(row => {
          const cells = row.querySelectorAll('td');
          if (cells.length >= 3) {
            tableData.push([
              cells[0].textContent,
              cells[1].textContent,
              cells[2].textContent
            ]);
          }
        });
        
        if (tableData.length === 0) {
          tableData.push(['No hay registros de vacunación', '', '']);
        }
        
        doc.autoTable({
          head: [['Fecha', 'Vacuna', 'Peso']],
          body: tableData,
          startY: 130,
          theme: 'grid',
          headStyles: { 
            fillColor: [122,174,216], 
            textColor: [255,255,255], 
            fontStyle: 'bold', 
            halign: 'center',
            fontSize: 12
          },
          bodyStyles: { 
            halign: 'center', 
            fontSize: 10 
          },
          styles: { 
            overflow: 'linebreak', 
            cellPadding: 5, 
            fontSize: 10,
            lineColor: [200, 200, 200],
            lineWidth: 0.1
          },
          margin: { left: 40, right: 40 },
          tableWidth: 'auto'
        });
        
        doc.save(`carnet_vacunacion_${mascotaNombre.replace(/\s+/g, '_')}.pdf`);
      };
      
      logoImg.onerror = function() {
        generatePdfWithoutLogo(doc, mascotaNombre);
      };
    });
  }
  
  function generatePdfWithoutLogo(doc, mascotaNombre) {
    // Título y encabezado sin logo
    doc.setFontSize(20);
    doc.setTextColor(122,174,216);
    doc.text('CARNET DE VACUNACIÓN', doc.internal.pageSize.getWidth() / 2, 40, { align: 'center' });
   
    doc.setFontSize(12);
    doc.setTextColor(0, 0, 0);
    doc.text(`Mascota: ${mascotaNombre}`, 40, 70);
    doc.text(`Fecha de emisión: ${new Date().toLocaleDateString()}`, 40, 90);
    
    const tableData = [];
    const tableRows = document.querySelectorAll('#dataTable tr:not(.empty)');
    
    tableRows.forEach(row => {
      const cells = row.querySelectorAll('td');
      if (cells.length >= 3) {
        tableData.push([
          cells[0].textContent,
          cells[1].textContent,
          cells[2].textContent
        ]);
      }
    });
    
    if (tableData.length === 0) {
      tableData.push(['No hay registros de vacunación', '', '']);
    }
    
    doc.autoTable({
      head: [['Fecha', 'Vacuna', 'Peso']],
      body: tableData,
      startY: 110,
      theme: 'grid',
      headStyles: { 
        fillColor: [122,174,216], 
        textColor: [255,255,255], 
        fontStyle: 'bold', 
        halign: 'center',
        fontSize: 12
      },
      bodyStyles: { 
        halign: 'center', 
        fontSize: 10 
      },
      styles: { 
        overflow: 'linebreak', 
        cellPadding: 5, 
        fontSize: 10,
        lineColor: [200, 200, 200],
        lineWidth: 0.1
      },
      margin: { left: 40, right: 40 },
      tableWidth: 'auto'
    });
    
    doc.save(`carnet_vacunacion_${mascotaNombre.replace(/\s+/g, '_')}.pdf`);
  }
});
</script>
</body>
</html>

<?php
mysqli_close($conexion);
?>