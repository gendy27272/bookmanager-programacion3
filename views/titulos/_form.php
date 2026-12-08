<?php
/** Formulario reutilizable. Variables: $datos, $errores, $textoBoton, $accion, $publicadores */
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
      <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="titulo" name="titulo" maxlength="100" value="<?= e($datos['titulo'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
      <label for="tipo" class="form-label">Tipo / Género <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="tipo" name="tipo" maxlength="30" list="tipos" value="<?= e($datos['tipo'] ?? '') ?>" required>
      <datalist id="tipos">
        <option value="novela"><option value="ensayo"><option value="historia"><option value="tecnología"><option value="poesía"><option value="infantil">
      </datalist>
    </div>
    <div class="col-md-6">
      <label for="id_pub" class="form-label">Editorial <span class="text-danger">*</span></label>
      <select class="form-select" id="id_pub" name="id_pub" required>
        <option value="">-- Selecciona una editorial --</option>
        <?php foreach ($publicadores as $p): ?>
          <option value="<?= (int) $p['id_pub'] ?>" <?= ((string) ($datos['id_pub'] ?? '') === (string) $p['id_pub']) ? 'selected' : '' ?>>
            <?= e($p['nombre_pub']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label for="fecha_pub" class="form-label">Fecha de publicación</label>
      <input type="date" class="form-control" id="fecha_pub" name="fecha_pub" value="<?= e($datos['fecha_pub'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="precio" class="form-label">Precio (US$)</label>
      <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" value="<?= e($datos['precio'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="avance" class="form-label">Avance (US$)</label>
      <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance" value="<?= e($datos['avance'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="regalias" class="form-label">Regalías (%)</label>
      <input type="number" step="1" min="0" max="100" class="form-control" id="regalias" name="regalias" value="<?= e($datos['regalias'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="ventas_ytd" class="form-label">Ventas del año</label>
      <input type="number" step="1" min="0" class="form-control" id="ventas_ytd" name="ventas_ytd" value="<?= e($datos['ventas_ytd'] ?? '') ?>">
    </div>
    <div class="col-12">
      <label for="notas" class="form-label">Notas</label>
      <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="200"><?= e($datos['notas'] ?? '') ?></textarea>
    </div>
  </div>
  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
