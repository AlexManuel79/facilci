<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Oferta <?= esc($oferta['numero_oferta']) ?></h2>
    <div>
        <a href="/ofertas/<?= $oferta['id'] ?>/pdf" target="_blank" class="btn btn-outline-primary">PDF</a>
        <a href="/ofertas/<?= $oferta['id'] ?>/edit" class="btn btn-outline-secondary">Editar</a>
    </div>
</div>
<div class="card mb-3"><div class="card-body">
    <p><strong>Fecha:</strong> <?= esc($oferta['fecha_oferta']) ?></p>
    <p><strong>Área:</strong> <?= esc($oferta['area_nombre']) ?></p>
    <p><strong>Cliente:</strong> <?= esc($oferta['cliente_nombre']) ?></p>
    <p><strong>Observaciones:</strong> <?= esc($oferta['observaciones']) ?></p>
</div></div>
<table class="table table-striped">
    <thead><tr><th>Código</th><th>Actividad</th><th>Cant</th><th>Precio</th><th>Importe</th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><?= esc($it['codigo']) ?></td>
            <td><?= esc($it['actividad']) ?></td>
            <td><?= esc($it['cantidad']) ?></td>
            <td><?= number_format((float)$it['precio'],2) ?></td>
            <td><?= number_format((float)$it['importe'],2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="4" class="text-end">TOTAL</th><th><?= number_format((float)$total,2) ?></th></tr></tfoot>
</table>
<form method="post" action="/ofertas/<?= $oferta['id'] ?>/facturar">
    <?= csrf_field() ?>
    <button class="btn btn-success">Facturar oferta</button>
    <a href="/ofertas" class="btn btn-outline-secondary">Volver</a>
</form>
<?= $this->endSection() ?>
