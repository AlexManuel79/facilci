<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Dashboard</h2>
    <div class="d-flex gap-2">
        <select id="mesSelector" class="form-select form-select-sm" style="width:180px;">
            <?php for ($m=1; $m<=12; $m++): ?>
                <option value="<?= $m ?>" <?= $m === (int) $month ? 'selected' : '' ?>>Mes <?= $m ?></option>
            <?php endfor; ?>
        </select>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Clientes activos</small><h4><?= esc($totalClients) ?></h4></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Facturas año</small><h4><?= esc($totalInvoices) ?></h4></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Facturas mes</small><h4><?= esc($invoicesThisMonth) ?></h4></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Firmadas</small><h4><?= esc($signedCount) ?></h4></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Firmadas total</small><h6>$ <?= number_format((float)$signedTotal,2) ?></h6></div></div></div>
    <div class="col-md-2"><div class="card"><div class="card-body"><small>Ciclo cobro</small><h4><?= esc($cicloCobro) ?> días</h4></div></div></div>
</div>

<div class="card">
    <div class="card-header"><strong>Plan vs Real por Área (<?= esc($year) ?>)</strong></div>
    <div class="table-responsive">
        <table class="table table-striped table-sm mb-0" id="tablaAreas">
            <thead>
                <tr>
                    <th>Área</th>
                    <th>Plan Mes</th>
                    <th>Real Mes</th>
                    <th>% Mes</th>
                    <th>Plan Acum</th>
                    <th>Real Acum</th>
                    <th>% Acum</th>
                    <th>Plan Año</th>
                    <th>Real Año</th>
                    <th>% Año</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= esc($row['area']) ?></td>
                        <td><?= number_format((float)$row['plan_mensual'],2) ?></td>
                        <td><?= number_format((float)$row['real_mes'],2) ?></td>
                        <td><?= number_format((float)$row['cumplimiento'],2) ?>%</td>
                        <td><?= number_format((float)$row['plan_acumulado'],2) ?></td>
                        <td><?= number_format((float)$row['real_acumulado'],2) ?></td>
                        <td><?= number_format((float)$row['cumplimiento_acum'],2) ?>%</td>
                        <td><?= number_format((float)$row['plan_anual'],2) ?></td>
                        <td><?= number_format((float)$row['real_anual'],2) ?></td>
                        <td><?= number_format((float)$row['cumplimiento_anual'],2) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('mesSelector')?.addEventListener('change', async (e) => {
    const mes = e.target.value;
    const res = await fetch(`/api/tabla-areas-por-mes?mes=${mes}`);
    if (!res.ok) return;
    const data = await res.json();
    if (!data.success) return;
    const tbody = document.querySelector('#tablaAreas tbody');
    tbody.innerHTML = '';
    data.areas.forEach((row) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.area}</td>
            <td>${Number(row.plan_mensual).toFixed(2)}</td>
            <td>${Number(row.real_mes).toFixed(2)}</td>
            <td>${Number(row.cumplimiento).toFixed(2)}%</td>
            <td>${Number(row.plan_acumulado).toFixed(2)}</td>
            <td>${Number(row.real_acumulado).toFixed(2)}</td>
            <td>${Number(row.cumplimiento_acum).toFixed(2)}%</td>
            <td>${Number(row.plan_anual).toFixed(2)}</td>
            <td>${Number(row.real_anual).toFixed(2)}</td>
            <td>${Number(row.cumplimiento_anual).toFixed(2)}%</td>
        `;
        tbody.appendChild(tr);
    });
});
</script>
<?= $this->endSection() ?>
