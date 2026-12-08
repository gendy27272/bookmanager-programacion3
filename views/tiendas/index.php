<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$base = '../../';
$pageTitle = 'Tiendas';
$active = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    Listado de tiendas
    <a href="crear.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr><th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>Estado</th><th>Zip</th><th class="text-end">Acciones</th></tr>
      </thead>
      <tbody>
      <?php foreach ($tiendas as $t): ?>
        <tr>
          <td><?= e($t['id_tienda']) ?></td>
          <td class="fw-semibold"><?= e($t['nombre_tienda']) ?></td>
          <td><?= e($t['dir_tienda']) ?></td>
          <td><?= e($t['ciudad']) ?></td>
          <td><?= e($t['estado']) ?></td>
          <td><?= e($t['zip']) ?></td>
          <td class="text-end text-nowrap">
            <a href="editar.php?id=<?= (int) $t['id_tienda'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Editar</a>
            <a href="eliminar.php?id=<?= (int) $t['id_tienda'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$tiendas): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No hay tiendas registradas.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
