<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h2>Facturas</h2>
    <a href="/facturas/create" class="btn btn-primary">Nueva factura</a>
</div>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-3"><input class="form-control" name="q" value="<?= esc($q ?? '') ?>" placeholder="Buscar"></div>
    <div class="col-md-2"><select class="form-select" name="estado"><option value="">Todos los estados</option><?php foreach($estados as $e): ?><option value="<?= $e['id'] ?>" <?= ($estado ?? '') == $e['id'] ? 'selected' : '' ?>><?= esc($e['nombre']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><input type="date" class="form-control" name="fecha_inicial" value="<?= esc($fecha_inicial ?? '') ?>"></div>
    <div class="col-md-2"><input type="date" class="form-control" name="fecha_final" value="<?= esc($fecha_final ?? '') ?>"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filtrar</button></div>
</form>
<table class="table table-striped table-sm">
    <thead><tr><th>Número</th><th>Fecha</th><th>Cliente</th><th>Área</th><th>Estado</th><th>Total</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($facturas as $f): ?>
        <tr>
            <td><?= esc($f['numero_factura']) ?></td>
            <td><?= esc($f['fecha_factura']) ?></td>
            <td><?= esc($f['cliente_nombre']) ?></td>
            <td><?= esc($f['area_nombre']) ?></td>
            <td><?= esc($f['estado_nombre']) ?></td>
            <td><?= number_format((float)$f['total'],2) ?></td>
            <td>
                <a href="/facturas/<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                <a href="/facturas/<?= $f['id'] ?>/edit" class="btn btn-sm btn-outline-secondary">Editar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
