<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = filter_var($_GET['id'] ?? ($_POST['id'] ?? null), FILTER_VALIDATE_INT);
$tienda = $id ? $tiendaModel->getById($id) : null;
if (!$tienda) {
    setFlash('danger', 'La tienda solicitada no existe.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        setFlash('success', 'La tienda se eliminó correctamente.');
    } catch (PDOException $e) {
        setFlash('danger', 'No se pudo eliminar la tienda.');
    }
    header('Location: index.php');
    exit;
}

$base = '../../';
$pageTitle = 'Eliminar tienda';
$active = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger">
  <div class="card-header text-danger"><i class="bi bi-exclamation-triangle"></i> Confirmar eliminación</div>
  <div class="card-body">
    <p>¿Seguro que deseas eliminar la siguiente tienda? Esta acción no se puede deshacer.</p>
    <dl class="row">
      <dt class="col-sm-3">ID</dt><dd class="col-sm-9"><?= e($tienda['id_tienda']) ?></dd>
      <dt class="col-sm-3">Nombre</dt><dd class="col-sm-9"><?= e($tienda['nombre_tienda']) ?></dd>
      <dt class="col-sm-3">Dirección</dt><dd class="col-sm-9"><?= e($tienda['dir_tienda']) ?></dd>
      <dt class="col-sm-3">Ciudad</dt><dd class="col-sm-9"><?= e($tienda['ciudad']) ?></dd>
    </dl>
    <form method="post" action="eliminar.php?id=<?= (int) $id ?>" class="d-flex gap-2">
      <input type="hidden" name="id" value="<?= (int) $id ?>">
      <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
      <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
