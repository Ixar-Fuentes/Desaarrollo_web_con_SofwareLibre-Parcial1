<?php
include("conf/conf.php");

// Verificar conexión
function h($v){ return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8"); }

//  Obtener ID 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cargar los  registro existente
$edit = null;
if ($id > 0) {
  $stmt = $con->prepare("SELECT id, nombre, telefono, dui, fecha_nacimiento,
                                departamento, distrito, colonia, calle_pol, casa_apto,
                                estado_civil, imagen
                         FROM personal WHERE id = ?");
  if(!$stmt){ die("Error al preparar SELECT: " . $con->error); }
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $edit = $res->fetch_assoc();
  $stmt->close();
}
if (!$edit) { header("Location: personal.php"); exit; }

//  actualización
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Tomar datos del POST (para mantener valores si falla)
  $edit['nombre']           = $_POST['nombre'] ?? '';
  $edit['telefono']         = $_POST['telefono'] ?? '';
  $edit['dui']              = $_POST['dui'] ?? '';
  $edit['fecha_nacimiento'] = $_POST['fecha_nacimiento'] ?? '';
  $edit['departamento']     = $_POST['departamento'] ?? '';
  $edit['distrito']         = $_POST['distrito'] ?? '';
  $edit['colonia']          = $_POST['colonia'] ?? '';
  $edit['calle_pol']        = $_POST['calle_pol'] ?? '';
  $edit['casa_apto']        = $_POST['casa_apto'] ?? '';
  $edit['estado_civil']     = $_POST['estado_civil'] ?? '';

  //  Imagen: SOLO guardar ruta/nombre; no subir 
  // Conserva la actual si no eligen nueva
  $rutaImagen = $edit['imagen'] ?? '';
  if (!empty($_FILES['imagen']['name'])) {
      
      $rutaImagen = basename($_FILES['imagen']['name']);
      
  }
  // ---------------------------------------------------------------

  // Validar DUI único 
  $chk = $con->prepare("SELECT id FROM personal WHERE dui = ? AND id <> ?");
  if(!$chk){ die("Error al preparar validación: " . $con->error); }
  $chk->bind_param("si", $edit['dui'], $id);
  $chk->execute();
  $duiExiste = $chk->get_result()->fetch_assoc();
  $chk->close();

  if ($duiExiste) {
    $error = "El DUI ingresado ya existe. Intenta con otro.";
  } else {
    // Actualizar
    $sql = "UPDATE personal
            SET nombre=?, telefono=?, dui=?, fecha_nacimiento=?,
                departamento=?, distrito=?, colonia=?, calle_pol=?, casa_apto=?,
                estado_civil=?, imagen=?
            WHERE id=?";
    $stmtU = $con->prepare($sql);
    if(!$stmtU){ die("Error al preparar UPDATE: " . $con->error); }
    $stmtU->bind_param(
      "sssssssssssi",
      $edit['nombre'], $edit['telefono'], $edit['dui'], $edit['fecha_nacimiento'],
      $edit['departamento'], $edit['distrito'], $edit['colonia'], $edit['calle_pol'], $edit['casa_apto'],
      $edit['estado_civil'], $rutaImagen, $id
    );
    $stmtU->execute();
    $stmtU->close();

    header("Location: personal.php?msg=actualizado");
    exit;
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Personal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "nav.php"; ?>

<div class="container mt-4">
  <h4>Editar Personal #<?= (int)$edit['id'] ?></h4>

  <?php if($error): ?>
    <div class="alert alert-warning"><?= h($error) ?></div>
  <?php endif; ?>


  <form method="post" enctype="multipart/form-data">
    <div class="form-row">
      <div class="form-group col-md-6">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required value="<?= h($edit['nombre']) ?>">
      </div>
      <div class="form-group col-md-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control" value="<?= h($edit['telefono']) ?>">
      </div>
      <div class="form-group col-md-3">
        <label>DUI</label>
        <input type="text" name="dui" class="form-control" required value="<?= h($edit['dui']) ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-4">
        <label>Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control" value="<?= h($edit['fecha_nacimiento']) ?>">
      </div>
      <div class="form-group col-md-4">
        <label>Departamento</label>
        <input type="text" name="departamento" class="form-control" value="<?= h($edit['departamento']) ?>">
      </div>
      <div class="form-group col-md-4">
        <label>Distrito</label>
        <input type="text" name="distrito" class="form-control" value="<?= h($edit['distrito']) ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-4">
        <label>Colonia</label>
        <input type="text" name="colonia" class="form-control" value="<?= h($edit['colonia']) ?>">
      </div>
      <div class="form-group col-md-4">
        <label>Calle / Polígono</label>
        <input type="text" name="calle_pol" class="form-control" value="<?= h($edit['calle_pol']) ?>">
      </div>
      <div class="form-group col-md-4">
        <label>Casa / Apartamento</label>
        <input type="text" name="casa_apto" class="form-control" value="<?= h($edit['casa_apto']) ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label>Estado civil</label>
        <input type="text" name="estado_civil" class="form-control" value="<?= h($edit['estado_civil']) ?>">
      </div>
      <div class="form-group col-md-6">
        <label>Fotografía (opcional)</label>

        <?php if(!empty($edit['imagen'])): ?>
          <!-- Mostramos solo un texto con el nombre/ruta actual -->
          <div class="mb-2">
            <small class="text-muted d-block mb-1">Ruta/Nombre actual:</small>
            <code><?= h($edit['imagen']) ?></code>
          </div>
        <?php endif; ?>

        <input type="file" name="imagen" class="form-control-file" accept="image/*">
        
      </div>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="personal.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>
