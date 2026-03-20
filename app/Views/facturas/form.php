<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<h2 class="mb-3"><?= $factura ? 'Editar factura' : 'Crear factura' ?></h2>
<form method="post" action="<?= esc($action) ?>">
    <?= csrf_field() ?>
    <div class="row g-3 mb-3">
        <div class="col-md-3"><label class="form-label">Fecha</label><input type="date" name="fecha_factura" class="form-control" value="<?= esc($factura['fecha_factura'] ?? date('Y-m-d')) ?>"></div>
        <div class="col-md-3"><label class="form-label">Área</label><select name="area_venta_id" class="form-select" required><?php foreach($areas as $a): ?><option value="<?= $a['id'] ?>" <?= (($factura['area_venta_id'] ?? '') == $a['id']) ? 'selected':'' ?>><?= esc($a['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Cliente</label><select name="cliente_id" class="form-select" required><?php foreach($clientes as $c): ?><option value="<?= $c['id'] ?>" <?= (($factura['cliente_id'] ?? '') == $c['id']) ? 'selected':'' ?>><?= esc($c['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Estado</label><select name="estado_id" class="form-select" <?= $factura ? '' : 'disabled' ?>><?php foreach($estados as $e): ?><option value="<?= $e['id'] ?>" <?= (($factura['estado_id'] ?? '') == $e['id']) ? 'selected':'' ?>><?= esc($e['nombre']) ?></option><?php endforeach; ?></select></div>
        <div class="col-12"><label class="form-label">Observaciones</label><textarea name="observaciones" class="form-control" rows="2"><?= esc($factura['observaciones'] ?? '') ?></textarea></div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Items</strong>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">Agregar item</button>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0" id="itemsTable">
                <thead><tr><th>Actividad</th><th>Cantidad</th><th></th></tr></thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach($items as $it): ?>
                        <tr>
                            <td>
                                <select name="actividad_id[]" class="form-select" required>
                                    <?php foreach($actividades as $a): ?>
                                        <option value="<?= $a['id'] ?>" data-precio="<?= $a['precio'] ?>" <?= $a['id'] == $it['actividad_id'] ? 'selected' : '' ?>><?= esc($a['codigo'] . ' - ' . $a['actividad']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" min="1" name="cantidad[]" class="form-control" value="<?= esc($it['cantidad']) ?>" required></td>
                            <td><button type="button" class="btn btn-sm btn-outline-danger remove-item">Quitar</button></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Guardar</button>
        <a href="/facturas" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

<template id="itemRowTpl">
<tr>
    <td>
        <select name="actividad_id[]" class="form-select" required>
            <?php foreach($actividades as $a): ?>
                <option value="<?= $a['id'] ?>" data-precio="<?= $a['precio'] ?>"><?= esc($a['codigo'] . ' - ' . $a['actividad']) ?></option>
            <?php endforeach; ?>
        </select>
    </td>
    <td><input type="number" min="1" name="cantidad[]" class="form-control" value="1" required></td>
    <td><button type="button" class="btn btn-sm btn-outline-danger remove-item">Quitar</button></td>
</tr>
</template>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const tbody = document.querySelector('#itemsTable tbody');
document.getElementById('addItemBtn').addEventListener('click', () => {
  const tpl = document.getElementById('itemRowTpl');
  tbody.appendChild(tpl.content.cloneNode(true));
});
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('remove-item')) {
    e.target.closest('tr').remove();
  }
});
if (tbody.children.length === 0) document.getElementById('addItemBtn').click();
</script>
<?= $this->endSection() ?>
