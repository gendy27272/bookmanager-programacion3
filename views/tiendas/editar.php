<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$tienda = $id ? $tiendaModel->getById($id) : null;
if (!$tienda) {
    setFlash('danger', 'La tienda solicitada no existe.');
    header('Location: index.php');
    exit;
}

$datos = $tienda;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tiendaModel->update($id, $_POST)) {
        setFlash('success', 'La tienda se actualizó correctamente.');
        header('Location: index.php');
        exit;
    }
    $errores = $tiendaModel->getErrores();
    $datos = $_POST;
}

$base = '../../';
$pageTitle = 'Editar tienda';
$active = 'tiendas';
$accion = 'editar.php?id=' . $id;
$textoBoton = 'Actualizar tienda';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Editar tienda #<?= (int) $id ?></div>
  <div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
