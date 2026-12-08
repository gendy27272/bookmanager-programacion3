<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$titulo = $id ? $tituloModel->getById($id) : null;
if (!$titulo) {
    setFlash('danger', 'El título solicitado no existe.');
    header('Location: index.php');
    exit;
}

$publicadores = $tituloModel->getPublicadores();
$datos = $titulo;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tituloModel->update($id, $_POST)) {
        setFlash('success', 'El título se actualizó correctamente.');
        header('Location: index.php');
        exit;
    }
    $errores = $tituloModel->getErrores();
    $datos = $_POST;
}

$base = '../../';
$pageTitle = 'Editar título';
$active = 'titulos';
$accion = 'editar.php?id=' . $id;
$textoBoton = 'Actualizar título';
require __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <div class="card-header">Editar título #<?= (int) $id ?></div>
  <div class="card-body">
    <?php require __DIR__ . '/_form.php'; ?>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
