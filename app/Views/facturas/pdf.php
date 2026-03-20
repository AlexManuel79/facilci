<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:6px}</style></head>
<body>
<h2>Factura <?= esc($factura['numero_factura']) ?></h2>
<p><strong>Fecha:</strong> <?= esc($factura['fecha_factura']) ?></p>
<p><strong>Cliente:</strong> <?= esc($factura['cliente_nombre']) ?></p>
<p><strong>Área:</strong> <?= esc($factura['area_nombre']) ?></p>
<p><strong>Estado:</strong> <?= esc($factura['estado_nombre']) ?></p>
<table>
<thead><tr><th>Código</th><th>Actividad</th><th>Cant.</th><th>Precio</th><th>Importe</th></tr></thead>
<tbody>
<?php foreach($items as $it): ?>
<tr>
<td><?= esc($it['codigo']) ?></td>
<td><?= esc($it['actividad']) ?></td>
<td><?= esc($it['cantidad']) ?></td>
<td><?= number_format((float)$it['precio'],2) ?></td>
<td><?= number_format((float)$it['importe'],2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot><tr><th colspan="4" style="text-align:right">TOTAL</th><th><?= number_format((float)$total,2) ?></th></tr></tfoot>
</table>
</body>
</html>
