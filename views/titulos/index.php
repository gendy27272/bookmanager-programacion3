<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$base = '../../';
$pageTitle = 'Títulos';
$active = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    Listado de títulos
    <a href="crear.php" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Nuevo título</a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th><th class="text-end">Precio</th><th class="text-end">Ventas</th><th>Publicación</th><th class="text-end">Acciones</th></tr>
      </thead>
      <tbody>
      <?php foreach ($titulos as $t): ?>
        <tr>
          <td><?= e($t['id_titulo']) ?></td>
          <td class="fw-semibold"><?= e($t['titulo']) ?></td>
          <td><span class="badge text-bg-info"><?= e($t['tipo']) ?></span></td>
          <td><?= e($t['nombre_pub'] ?? 'Sin editorial') ?></td>
          <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
          <td class="text-end"><?= $t['ventas_ytd'] !== null ? number_format((int) $t['ventas_ytd']) : '—' ?></td>
          <td><?= e($t['fecha_pub']) ?></td>
          <td class="text-end text-nowrap">
            <a href="editar.php?id=<?= (int) $t['id_titulo'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Editar</a>
            <a href="eliminar.php?id=<?= (int) $t['id_titulo'] ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$titulos): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
