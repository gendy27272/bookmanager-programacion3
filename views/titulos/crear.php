<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tituloModel->create($_POST)) {
        setFlash('success', 'El título se creó correctamente.');
        header('Location: index.php');
        exit;
    }
    $errores = $tituloModel->getErrores();
    $datos = $_POST;
}

$base = '../../';
$pageTitle = 'Nuevo título';
$active = 'titulos';
$accion = 'crear.php';
$textoBoton = 'Guardar título';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Registrar título</div>
  <div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
