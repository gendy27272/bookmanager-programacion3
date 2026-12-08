<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = filter_var($_GET['id'] ?? ($_POST['id'] ?? null), FILTER_VALIDATE_INT);
$titulo = $id ? $tituloModel->getById($id) : null;
if (!$titulo) {
    setFlash('danger', 'El título solicitado no existe.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        setFlash('success', 'El título se eliminó correctamente.');
    } catch (PDOException $e) {
        setFlash('danger', 'No se pudo eliminar el título.');
    }
    header('Location: index.php');
    exit;
}

$base = '../../';
$pageTitle = 'Eliminar título';
$active = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card border-danger">
  <div class="card-header text-danger"><i class="bi bi-exclamation-triangle"></i> Confirmar eliminación</div>
  <div class="card-body">
    <p>¿Seguro que deseas eliminar el siguiente título? Esta acción no se puede deshacer.</p>
    <dl class="row">
      <dt class="col-sm-3">ID</dt><dd class="col-sm-9"><?= e($titulo['id_titulo']) ?></dd>
      <dt class="col-sm-3">Título</dt><dd class="col-sm-9"><?= e($titulo['titulo']) ?></dd>
      <dt class="col-sm-3">Tipo</dt><dd class="col-sm-9"><?= e($titulo['tipo']) ?></dd>
      <dt class="col-sm-3">Editorial</dt><dd class="col-sm-9"><?= e($titulo['nombre_pub'] ?? 'Sin editorial') ?></dd>
    </dl>
    <form method="post" action="eliminar.php?id=<?= (int) $id ?>" class="d-flex gap-2">
      <input type="hidden" name="id" value="<?= (int) $id ?>">
      <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
      <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
