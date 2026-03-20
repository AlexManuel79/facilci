<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<h2 class="mb-3"><?= $plan ? 'Editar plan' : 'Crear plan' ?></h2>
<form method="post" action="<?= esc($action) ?>" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-4">
        <label class="form-label">Área de venta</label>
        <select name="area_venta_id" class="form-select" <?= $plan ? 'disabled' : '' ?> required>
            <option value="">Seleccione...</option>
            <?php foreach ($areas as $a): ?>
                <option value="<?= $a['id'] ?>" <?= (($plan['area_venta_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= esc($a['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><label class="form-label">Año</label><input type="number" class="form-control" name="anno" value="<?= esc($plan['anno'] ?? date('Y')) ?>" <?= $plan ? 'readonly' : '' ?> required></div>
    <div class="col-md-2"><label class="form-label">Mes</label><input type="number" class="form-control" min="1" max="12" name="mes" value="<?= esc($plan['mes'] ?? date('n')) ?>" <?= $plan ? 'readonly' : '' ?> required></div>
    <div class="col-md-4"><label class="form-label">Plan</label><input type="number" step="0.01" class="form-control" name="plan" value="<?= esc($plan['plan'] ?? '0') ?>" required></div>
    <div class="col-12"><button class="btn btn-primary">Guardar</button> <a href="/planes" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
<?= $this->endSection() ?>
