<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<h2 class="mb-3"><?= $cliente ? 'Editar cliente' : 'Crear cliente' ?></h2>
<form method="post" action="<?= esc($action) ?>" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="nombre" value="<?= esc($cliente['nombre'] ?? '') ?>" required></div>
    <div class="col-md-3"><label class="form-label">Nº contrato</label><input class="form-control" name="numero_contrato" value="<?= esc($cliente['numero_contrato'] ?? '') ?>" required></div>
    <div class="col-md-3"><label class="form-label">Fecha contrato</label><input type="date" class="form-control" name="fecha_contrato" value="<?= esc($cliente['fecha_contrato'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">REEUP</label><input class="form-control" name="codigo_reeup" value="<?= esc($cliente['codigo_reeup'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">NIT</label><input class="form-control" name="codigo_nit" value="<?= esc($cliente['codigo_nit'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Cuenta CUP</label><input class="form-control" name="cuenta_bancaria_cup" value="<?= esc($cliente['cuenta_bancaria_cup'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Teléfonos</label><input class="form-control" name="telefonos" value="<?= esc($cliente['telefonos'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Correo</label><input class="form-control" name="correo_electronico" value="<?= esc($cliente['correo_electronico'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Dirección</label><textarea class="form-control" name="direccion_postal" rows="2"><?= esc($cliente['direccion_postal'] ?? '') ?></textarea></div>
    <div class="col-md-4"><label class="form-label">Director</label><input class="form-control" name="nombre_director" value="<?= esc($cliente['nombre_director'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label">CI Director</label><input class="form-control" name="ci_director" value="<?= esc($cliente['ci_director'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Económico</label><input class="form-control" name="nombre_economico" value="<?= esc($cliente['nombre_economico'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label">CI Económico</label><input class="form-control" name="ci_economico" value="<?= esc($cliente['ci_economico'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Cliente Versat</label><input class="form-control" name="clienteversat" value="<?= esc($cliente['clienteversat'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Cuenta Versat</label><input class="form-control" name="cuentaversat" value="<?= esc($cliente['cuentaversat'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Vencimiento contrato</label><input type="date" class="form-control" name="fecha_vencimiento_contrato" value="<?= esc($cliente['fecha_vencimiento_contrato'] ?? '') ?>"></div>
    <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="activo" value="1" <?= !isset($cliente['activo']) || $cliente['activo'] ? 'checked' : '' ?>><label class="form-check-label">Activo</label></div></div>
    <div class="col-12"><button class="btn btn-primary">Guardar</button> <a href="/clientes" class="btn btn-outline-secondary">Cancelar</a></div>
</form>

<?php if ($cliente): ?>
<hr>
<h5>Contrato PDF</h5>
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data" class="row g-2">
    <?= csrf_field() ?>
    <input type="hidden" name="subir_pdf" value="1">
    <div class="col-md-5"><input type="file" name="contrato_pdf" class="form-control" accept="application/pdf" required></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Subir PDF</button></div>
</form>
<?php if (!empty($cliente['contrato_pdf'])): ?>
    <p class="mt-2"><a target="_blank" href="/<?= esc($cliente['contrato_pdf']) ?>">Ver contrato actual</a></p>
<?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>
