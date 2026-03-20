<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Ofertas</h2>
    <a href="/ofertas/create" class="btn btn-primary">Nueva oferta</a>
</div>
<table class="table table-striped">
    <thead><tr><th>Número</th><th>Fecha</th><th>Área</th><th>Cliente</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($ofertas as $o): ?>
        <tr>
            <td><?= esc($o['numero_oferta']) ?></td>
            <td><?= esc($o['fecha_oferta']) ?></td>
            <td><?= esc($o['area_nombre']) ?></td>
            <td><?= esc($o['cliente_nombre']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="/ofertas/<?= $o['id'] ?>">Ver</a>
                <a class="btn btn-sm btn-outline-secondary" href="/ofertas/<?= $o['id'] ?>/edit">Editar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
