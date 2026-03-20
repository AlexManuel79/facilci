<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Factura <?= esc($factura['numero_factura']) ?></h2>
    <div>
        <a href="/facturas/<?= $factura['id'] ?>/pdf" target="_blank" class="btn btn-outline-primary">PDF</a>
        <a href="/facturas/<?= $factura['id'] ?>/export-obl" class="btn btn-outline-secondary">Exportar OBL</a>
        <a href="/facturas/<?= $factura['id'] ?>/edit" class="btn btn-outline-secondary">Editar</a>
    </div>
</div>
<div class="card mb-3"><div class="card-body">
    <p><strong>Fecha:</strong> <?= esc($factura['fecha_factura']) ?></p>
    <p><strong>Cliente:</strong> <?= esc($factura['cliente_nombre']) ?></p>
    <p><strong>Área:</strong> <?= esc($factura['area_nombre']) ?></p>
    <p><strong>Estado:</strong> <?= esc($factura['estado_nombre']) ?></p>
    <p><strong>Observaciones:</strong> <?= esc($factura['observaciones']) ?></p>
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
<a href="/facturas" class="btn btn-outline-secondary">Volver</a>
<?= $this->endSection() ?>
