<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->count();
$totalTitulos = $tituloModel->count();
$totalEditoriales = $tituloModel->countPublicadores();
$precioPromedio = $tituloModel->precioPromedio();
$recientes = array_slice($tituloModel->getAll(), 0, 5);

$base = '';
$pageTitle = 'Panel de control';
$active = 'inicio';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
      <div><div class="stat-label">Tiendas</div><div class="stat-value"><?= $totalTiendas ?></div></div>
      <i class="bi bi-shop stat-icon"></i></div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card green h-100"><div class="card-body d-flex justify-content-between align-items-center">
      <div><div class="stat-label">Títulos</div><div class="stat-value"><?= $totalTitulos ?></div></div>
      <i class="bi bi-journal-bookmark stat-icon"></i></div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card cyan h-100"><div class="card-body d-flex justify-content-between align-items-center">
      <div><div class="stat-label">Editoriales</div><div class="stat-value"><?= $totalEditoriales ?></div></div>
      <i class="bi bi-building stat-icon"></i></div></div>
  </div>
  <div class="col-md-6 col-xl-3">
    <div class="card stat-card yellow h-100"><div class="card-body d-flex justify-content-between align-items-center">
      <div><div class="stat-label">Precio promedio</div><div class="stat-value">$<?= number_format($precioPromedio, 2) ?></div></div>
      <i class="bi bi-currency-dollar stat-icon"></i></div></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        Últimos títulos registrados
        <a href="views/titulos/index.php" class="btn btn-sm btn-primary">Ver todos</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Título</th><th>Editorial</th><th class="text-end">Precio</th></tr></thead>
          <tbody>
          <?php foreach ($recientes as $t): ?>
            <tr>
              <td><?= e($t['titulo']) ?></td>
              <td><?= e($t['nombre_pub'] ?? 'Sin editorial') ?></td>
              <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$recientes): ?>
            <tr><td colspan="3" class="text-center text-muted py-4">Aún no hay títulos registrados.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Accesos rápidos</div>
      <div class="card-body d-grid gap-2">
        <a class="btn btn-outline-primary" href="views/tiendas/crear.php"><i class="bi bi-plus-circle"></i> Nueva tienda</a>
        <a class="btn btn-outline-success" href="views/titulos/crear.php"><i class="bi bi-plus-circle"></i> Nuevo título</a>
        <a class="btn btn-outline-secondary" href="views/tiendas/index.php"><i class="bi bi-shop"></i> Gestionar tiendas</a>
        <a class="btn btn-outline-secondary" href="views/titulos/index.php"><i class="bi bi-journal-bookmark"></i> Gestionar títulos</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
