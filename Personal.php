<?php
// Mostrar errores útiles en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conf/conf.php");
if (!isset($con) || !$con instanceof mysqli) {
  die("No hay conexión \$con. Revisa conf/conf.php");
}

// --- Eliminar (con prepare) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $id = (int)$_POST['delete_id'];
  $stmt = $con->prepare("DELETE FROM personal WHERE id = ?");
  if (!$stmt) { die("Error al preparar DELETE: " . $con->error); }
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: " . basename(__FILE__) . "?msg=eliminado");
  exit;
}

// --- Consulta ---
$sql = "SELECT
          id, nombre, telefono, dui, fecha_nacimiento,
          departamento, distrito, direccion, colonia, calle_pol, casa_apto,
          estado_civil, imagen, fecha_registro
        FROM personal
        ORDER BY id ASC";

$res = $con->query($sql);
if ($res === false) {
  die("Error en SELECT: " . $con->error);
}

// Calcular edad
function edad_desde_fecha(?string $fecha): string {
  if (empty($fecha)) return "";
  try {
    $n = new DateTime($fecha);
    $h = new DateTime();
    return (string)$h->diff($n)->y;
  } catch (Exception $e) { return ""; }
}

// Ruta del avatar fijo
$AVATAR_PATH = 'img/avatarr.jpg'; 
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Gestión de Personal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include "nav.php"; ?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Personal</h4>
    <a href="agregar-personal.php" class="btn btn-success">Nuevo Personal</a>
  </div>

  <?php if(isset($_GET['msg'])): ?>
    <?php if($_GET['msg']==='guardado'): ?>
      <div class="alert alert-success">Registro agregado correctamente.</div>
    <?php elseif($_GET['msg']==='actualizado'): ?>
      <div class="alert alert-info">Registro actualizado correctamente.</div>
    <?php elseif($_GET['msg']==='eliminado'): ?>
      <div class="alert alert-danger">Registro eliminado.</div>
    <?php endif; ?>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>N°</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>DUI</th>
        <th>Fecha Nacimiento</th>
        <th>Departamento</th>
        <th>Distrito</th>
        <th>Dirección</th>
        <th>Estado Civil</th>
        <th>Fotografía</th>
        <th>Edad</th>
        <th>Fecha Registro</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($res && $res->num_rows > 0): ?>
        <?php while($row = $res->fetch_assoc()): ?>
          <?php
            // Dirección concatenada: Colonia, Calle, Casa
            $direccion_concat = trim(
              implode(', ', array_filter([
                $row['colonia'] ?? '',
                $row['calle_pol'] ?? '',
                $row['casa_apto'] ?? ''
              ])),
            ', ');
            $edad = edad_desde_fecha($row['fecha_nacimiento'] ?? '');
          ?>
          <tr>
            <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['telefono']) ?></td>
            <td><?= htmlspecialchars($row['dui']) ?></td>
            <td><?= htmlspecialchars($row['fecha_nacimiento']) ?></td>
            <td><?= htmlspecialchars($row['departamento']) ?></td>
            <td><?= htmlspecialchars($row['distrito']) ?></td>
            <td><?= htmlspecialchars($direccion_concat) ?></td>
            <td><?= htmlspecialchars($row['estado_civil']) ?></td>

            <!-- SIEMPRE avatar fijo -->
            <td class="text-center">
              <img
                src="<?= htmlspecialchars($AVATAR_PATH) ?>"
                width="50" height="50"
                class="rounded-circle"
                alt="avatar"
                onerror="this.onerror=null;this.src='<?= htmlspecialchars($AVATAR_PATH) ?>';">
            </td>

            <td><?= htmlspecialchars($edad) ?></td>
            <td><?= htmlspecialchars($row['fecha_registro']) ?></td>
            <td>
              <a href="editar-personal.php?id=<?= (int)$row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
              <form method="post" action="<?= htmlspecialchars(basename(__FILE__)) ?>" class="d-inline"
                    onsubmit="return confirm('¿Eliminar este registro?');">
                <input type="hidden" name="delete_id" value="<?= (int)$row['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="13" class="text-center text-muted">No hay registros de personal.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
