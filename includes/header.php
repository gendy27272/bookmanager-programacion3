<?php
/**
 * Cabecera común: <head> de Bootstrap 5 + menú lateral.
 * Variables esperadas: $base (ruta relativa a la raíz), $pageTitle, $active.
 */
require_once __DIR__ . '/helpers.php';
$base      = $base      ?? '';
$pageTitle = $pageTitle ?? 'BookManager';
$active    = $active    ?? '';
$flash     = getFlash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | BookManager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e($base) ?>assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
  <nav id="sidebar">
    <a class="brand" href="<?= e($base) ?>index.php"><i class="bi bi-book-half fs-4"></i> BookManager</a>
    <hr>
    <ul class="nav flex-column">
      <li><a class="nav-link <?= $active === 'inicio' ? 'active' : '' ?>" href="<?= e($base) ?>index.php"><i class="bi bi-speedometer2"></i> Inicio</a></li>
    </ul>
    <div class="sidebar-heading">Gestión</div>
    <ul class="nav flex-column">
      <li><a class="nav-link <?= $active === 'tiendas' ? 'active' : '' ?>" href="<?= e($base) ?>views/tiendas/index.php"><i class="bi bi-shop"></i> Tiendas</a></li>
      <li><a class="nav-link <?= $active === 'titulos' ? 'active' : '' ?>" href="<?= e($base) ?>views/titulos/index.php"><i class="bi bi-journal-bookmark"></i> Títulos</a></li>
    </ul>
  </nav>

  <div id="content-wrapper">
    <header class="topbar">
      <button class="btn btn-outline-primary d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')" aria-label="Abrir menú">
        <i class="bi bi-list"></i>
      </button>
      <h1 class="h5 mb-0 text-secondary"><?= e($pageTitle) ?></h1>
    </header>

    <main>
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show" role="alert">
          <?= e($flash['mensaje']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
      <?php endif; ?>
