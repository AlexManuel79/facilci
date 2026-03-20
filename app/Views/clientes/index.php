<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Clientes</h2>
    <a href="/clientes/create" class="btn btn-primary">Nuevo cliente</a>
</div>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" name="q" value="<?= esc($q ?? '') ?>" placeholder="Buscar por nombre o contrato"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Buscar</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped">
    <thead><tr><th>ID</th><th>Nombre</th><th>Contrato</th><th>Activo</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= esc($c['id']) ?></td>
            <td><?= esc($c['nombre']) ?></td>
            <td><?= esc($c['numero_contrato']) ?></td>
            <td><?= !empty($c['activo']) ? 'Sí' : 'No' ?></td>
            <td>
                <a href="/clientes/<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                <a href="/clientes/<?= $c['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Editar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
