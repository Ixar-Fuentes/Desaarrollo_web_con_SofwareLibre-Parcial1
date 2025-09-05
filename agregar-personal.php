<?php
include("conf/conf.php");

//  Procesar formulario 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre        = $_POST['nombre'] ?? '';
    $telefono      = $_POST['telefono'] ?? '';
    $dui           = $_POST['dui'] ?? '';
    $fecha_nac     = $_POST['fecha_nacimiento'] ?? '';
    $departamento  = $_POST['departamento'] ?? '';
    $distrito      = $_POST['distrito'] ?? '';
    $colonia       = $_POST['colonia'] ?? '';
    $calle_pol     = $_POST['calle_pol'] ?? '';
    $casa_apto     = $_POST['casa_apto'] ?? '';
    $estado_civil  = $_POST['estado_civil'] ?? '';

    // Imagen: SOLO guardar la "ruta" (nombre)
    
    $rutaImagen = '';
    if (!empty($_FILES['imagen']['name'])) {
        // Guardamos únicamente el NOMBRE del archivo seleccionado
        $rutaImagen = basename($_FILES['imagen']['name']);
        
    }
    // -----------------------------------------------------------

    // Validar DUI único
    $check = $con->prepare("SELECT id FROM personal WHERE dui=?");
    $check->bind_param("s", $dui);
    $check->execute();
    $existe = $check->get_result()->fetch_assoc();

    if ($existe) {
        header("Location: agregar-personal.php?error=dui");
        exit;
    }

    // Insertar registro
    $stmt = $con->prepare("INSERT INTO personal 
        (nombre, telefono, dui, fecha_nacimiento, departamento, distrito, colonia, calle_pol, casa_apto, estado_civil, imagen) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?)");

    if (!$stmt) {
        die("Error en INSERT: " . $con->error);
    }

    $stmt->bind_param(
        "sssssssssss", 
        $nombre, $telefono, $dui, $fecha_nac, $departamento, $distrito, 
        $colonia, $calle_pol, $casa_apto, $estado_civil, $rutaImagen
    );
    $stmt->execute();
    $stmt->close();

    header("Location: personal.php?msg=guardado");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Agregar Personal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "nav.php"; ?>

<div class="container mt-4">
  <h4>Nuevo Personal</h4>

  <?php if(isset($_GET['error']) && $_GET['error']==='dui'): ?>
    <div class="alert alert-warning">El DUI ya existe, intenta con otro.</div>
  <?php endif; ?>

  
  <form method="post" enctype="multipart/form-data">
    <div class="form-group">
      <label>Nombre</label>
      <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Teléfono</label>
      <input type="text" name="telefono" class="form-control">
    </div>

    <div class="form-group">
      <label>DUI</label>
      <input type="text" name="dui" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Fecha de Nacimiento</label>
      <input type="date" name="fecha_nacimiento" class="form-control">
    </div>

    <div class="form-group">
      <label>Departamento</label>
      <input type="text" name="departamento" class="form-control">
    </div>

    <div class="form-group">
      <label>Distrito</label>
      <input type="text" name="distrito" class="form-control">
    </div>

    <div class="form-group">
      <label>Colonia</label>
      <input type="text" name="colonia" class="form-control">
    </div>

    <div class="form-group">
      <label>Calle / Polígono</label>
      <input type="text" name="calle_pol" class="form-control">
    </div>

    <div class="form-group">
      <label>Casa / Apartamento</label>
      <input type="text" name="casa_apto" class="form-control">
    </div>

    <div class="form-group">
      <label>Estado Civil</label>
      <input type="text" name="estado_civil" class="form-control">
    </div>

    <div class="form-group">
      <label>Fotografía</label>
      <input type="file" name="imagen" class="form-control-file" accept="image/*">
      
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="personal.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>
