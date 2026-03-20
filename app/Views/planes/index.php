<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Planes</h2>
    <a href="/planes/create" class="btn btn-primary">Nuevo plan</a>
</div>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="area" class="form-select">
            <option value="">Todas las áreas</option>
            <?php foreach ($areas as $a): ?>
                <option value="<?= $a['id'] ?>" <?= ($filtros['area'] ?? '') == $a['id'] ? 'selected' : '' ?>><?= esc($a['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><input type="number" class="form-control" name="anno" placeholder="Año" value="<?= esc($filtros['anno'] ?? '') ?>"></div>
    <div class="col-md-2"><input type="number" class="form-control" name="mes" min="1" max="12" placeholder="Mes" value="<?= esc($filtros['mes'] ?? '') ?>"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filtrar</button></div>
</form>
<table class="table table-striped">
    <thead><tr><th>Área</th><th>Año</th><th>Mes</th><th>Plan</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($planes as $p): ?>
        <tr>
            <td><?= esc($p['area_nombre']) ?></td>
            <td><?= esc($p['anno']) ?></td>
            <td><?= esc($p['mes']) ?></td>
            <td><?= number_format((float)$p['plan'], 2) ?></td>
            <td><a href="/planes/<?= $p['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Editar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
