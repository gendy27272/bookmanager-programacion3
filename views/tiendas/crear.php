<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tiendaModel->create($_POST)) {
        setFlash('success', 'La tienda se creó correctamente.');
        header('Location: index.php');
        exit;
    }
    $errores = $tiendaModel->getErrores();
    $datos = $_POST;
}

$base = '../../';
$pageTitle = 'Nueva tienda';
$active = 'tiendas';
$accion = 'crear.php';
$textoBoton = 'Guardar tienda';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Registrar tienda</div>
  <div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
