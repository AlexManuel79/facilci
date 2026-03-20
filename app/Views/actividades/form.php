<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<h2 class="mb-3"><?= $actividad ? 'Editar actividad' : 'Crear actividad' ?></h2>
<form method="post" action="<?= esc($action) ?>" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-3"><label class="form-label">Código</label><input class="form-control" name="codigo" value="<?= esc($actividad['codigo'] ?? '') ?>" required></div>
    <div class="col-md-5"><label class="form-label">Actividad</label><input class="form-control" name="actividad" value="<?= esc($actividad['actividad'] ?? '') ?>" required></div>
    <div class="col-md-2"><label class="form-label">Precio</label><input class="form-control" type="number" step="0.01" name="precio" value="<?= esc($actividad['precio'] ?? '0') ?>" required></div>
    <div class="col-md-2 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="activo" value="1" <?= !isset($actividad['activo']) || $actividad['activo'] ? 'checked' : '' ?>><label class="form-check-label">Activo</label></div></div>
    <div class="col-12"><button class="btn btn-primary">Guardar</button> <a href="/actividades" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
<?= $this->endSection() ?>
