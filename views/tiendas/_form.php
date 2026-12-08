<?php
/** Formulario reutilizable. Variables: $datos (array), $errores (array), $textoBoton, $accion */
?>
<?php if (!empty($errores)): ?>
  <div class="alert alert-danger">
    <strong>Corrige los siguientes errores:</strong>
    <ul class="mb-0">
      <?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" action="<?= e($accion) ?>" novalidate>
  <div class="row g-3">
    <div class="col-md-8">
      <label for="nombre_tienda" class="form-label">Nombre de la tienda <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="60" value="<?= e($datos['nombre_tienda'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
      <label for="zip" class="form-label">Código postal</label>
      <input type="text" class="form-control" id="zip" name="zip" maxlength="10" value="<?= e($datos['zip'] ?? '') ?>">
    </div>
    <div class="col-12">
      <label for="dir_tienda" class="form-label">Dirección</label>
      <input type="text" class="form-control" id="dir_tienda" name="dir_tienda" maxlength="80" value="<?= e($datos['dir_tienda'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label for="ciudad" class="form-label">Ciudad</label>
      <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="40" value="<?= e($datos['ciudad'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label for="estado" class="form-label">Estado / Provincia</label>
      <input type="text" class="form-control" id="estado" name="estado" maxlength="40" value="<?= e($datos['estado'] ?? '') ?>">
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
