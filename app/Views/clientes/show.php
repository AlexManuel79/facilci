<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<h2 class="mb-3">Cliente: <?= esc($cliente['nombre']) ?></h2>
<div class="card">
    <div class="card-body">
        <p><strong>Contrato:</strong> <?= esc($cliente['numero_contrato']) ?></p>
        <p><strong>Correo:</strong> <?= esc($cliente['correo_electronico']) ?></p>
        <p><strong>Teléfonos:</strong> <?= esc($cliente['telefonos']) ?></p>
        <p><strong>Dirección:</strong> <?= esc($cliente['direccion_postal']) ?></p>
        <p><strong>Activo:</strong> <?= !empty($cliente['activo']) ? 'Sí' : 'No' ?></p>
        <?php if (!empty($cliente['contrato_pdf'])): ?>
            <p><strong>Contrato PDF:</strong> <a target="_blank" href="/<?= esc($cliente['contrato_pdf']) ?>">Abrir</a></p>
        <?php endif; ?>
    </div>
</div>
<a href="/clientes" class="btn btn-outline-secondary mt-3">Volver</a>
<?= $this->endSection() ?>
