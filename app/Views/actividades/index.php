<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Actividades</h2>
    <a href="/actividades/create" class="btn btn-primary">Nueva actividad</a>
</div>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="q" value="<?= esc($q ?? '') ?>" placeholder="Buscar por código o actividad"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
</form>
<table class="table table-striped">
    <thead><tr><th>Código</th><th>Actividad</th><th>Precio</th><th>Activo</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($actividades as $a): ?>
        <tr>
            <td><?= esc($a['codigo']) ?></td>
            <td><?= esc($a['actividad']) ?></td>
            <td><?= number_format((float)$a['precio'], 2) ?></td>
            <td><?= !empty($a['activo']) ? 'Sí' : 'No' ?></td>
            <td><a href="/actividades/<?= $a['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Editar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
