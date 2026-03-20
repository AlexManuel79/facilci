<?php

namespace App\Controllers;

use App\Models\ActividadModel;
use App\Models\AreaVentaModel;
use App\Models\ClienteModel;
use App\Models\EstadoFacturaModel;
use App\Models\FacturaItemModel;
use App\Models\FacturaModel;
use Dompdf\Dompdf;

class FacturasController extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $estado = $this->request->getGet('estado');
        $fechaInicial = $this->request->getGet('fecha_inicial');
        $fechaFinal = $this->request->getGet('fecha_final');

        $builder = (new FacturaModel())
            ->select('facturas.*, clientes.nombre as cliente_nombre, areas_venta.nombre as area_nombre, estados_factura.nombre as estado_nombre')
            ->join('clientes', 'clientes.id = facturas.cliente_id')
            ->join('areas_venta', 'areas_venta.id = facturas.area_venta_id')
            ->join('estados_factura', 'estados_factura.id = facturas.estado_id');

        if ($q !== '') {
            $builder->groupStart()
                ->like('facturas.numero_factura', $q)
                ->orLike('clientes.nombre', $q)
                ->orLike('areas_venta.nombre', $q)
                ->groupEnd();
        }

        if ($estado) {
            if (is_numeric($estado)) {
                $builder->where('facturas.estado_id', (int) $estado);
            } else {
                $builder->where('LOWER(estados_factura.nombre)', strtolower((string) $estado));
            }
        }

        if ($fechaInicial) {
            $builder->where('facturas.fecha_factura >=', $fechaInicial);
        }
        if ($fechaFinal) {
            $builder->where('facturas.fecha_factura <=', $fechaFinal);
        }

        $facturas = $builder->orderBy('facturas.fecha_factura', 'DESC')->findAll();

        $itemModel = new FacturaItemModel();
        foreach ($facturas as &$factura) {
            $factura['total'] = (float) ($itemModel->selectSum('importe')->where('factura_id', $factura['id'])->first()['importe'] ?? 0);
        }

        return view('facturas/index', [
            'facturas' => $facturas,
            'q' => $q,
            'estado' => $estado,
            'fecha_inicial' => $fechaInicial,
            'fecha_final' => $fechaFinal,
            'estados' => (new EstadoFacturaModel())->findAll(),
        ]);
    }

    public function create()
    {
        if ($this->request->is('post')) {
            $facturaId = $this->saveFactura();
            return redirect()->to('/facturas/' . $facturaId)->with('success', 'Factura creada exitosamente.');
        }

        return view('facturas/form', [
            'factura'     => null,
            'items'       => [],
            'areas'       => (new AreaVentaModel())->orderBy('nombre')->findAll(),
            'clientes'    => (new ClienteModel())->where('activo', 1)->orderBy('nombre')->findAll(),
            'actividades' => (new ActividadModel())->where('activo', 1)->orderBy('codigo')->findAll(),
            'estados'     => (new EstadoFacturaModel())->findAll(),
            'action'      => '/facturas/create',
        ]);
    }

    public function edit(int $id)
    {
        $facturaModel = new FacturaModel();
        $itemModel = new FacturaItemModel();

        $factura = $facturaModel->find($id);
        if (! $factura) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            $db = db_connect();
            $db->transStart();

            $facturaModel->update($id, [
                'area_venta_id' => (int) $this->request->getPost('area_venta_id'),
                'cliente_id'    => (int) $this->request->getPost('cliente_id'),
                'estado_id'     => (int) $this->request->getPost('estado_id'),
                'observaciones' => $this->request->getPost('observaciones'),
            ]);

            $itemModel->where('factura_id', $id)->delete();
            $this->saveItems($id);

            $db->transComplete();

            return redirect()->to('/facturas/' . $id)->with('success', 'Factura actualizada exitosamente.');
        }

        $items = $itemModel
            ->select('factura_items.*, actividades.codigo, actividades.actividad')
            ->join('actividades', 'actividades.id = factura_items.actividad_id')
            ->where('factura_id', $id)
            ->findAll();

        return view('facturas/form', [
            'factura'     => $factura,
            'items'       => $items,
            'areas'       => (new AreaVentaModel())->orderBy('nombre')->findAll(),
            'clientes'    => (new ClienteModel())->where('activo', 1)->orderBy('nombre')->findAll(),
            'actividades' => (new ActividadModel())->where('activo', 1)->orderBy('codigo')->findAll(),
            'estados'     => (new EstadoFacturaModel())->findAll(),
            'action'      => '/facturas/' . $id . '/edit',
        ]);
    }

    public function show(int $id)
    {
        $data = $this->buildShowData($id);
        if (! $data['factura']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('facturas/show', $data);
    }

    public function pdf(int $id)
    {
        $data = $this->buildShowData($id);
        if (! $data['factura']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = view('facturas/pdf', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="factura_' . $id . '.pdf"')
            ->setBody($dompdf->output());
    }

    public function exportObl(int $id)
    {
        $data = $this->buildShowData($id);
        $factura = $data['factura'];
        if (! $factura) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $total = (float) $data['total'];

        $lines = [
            '[Obligacion]',
            'Concepto=Obligacion por Factura Emitida',
            'Tipo={7DE34F15-C9BA-4FE0-AEE6-B5E85ADB84DC}',
            'Unidad=' . ($factura['centrocosto'] ?? ''),
            'Entidad=' . ($factura['clienteversat'] ?? ''),
            'Numero=' . $factura['numero_factura'],
            'Fechaemi=' . date('d/m/Y', strtotime((string) $factura['fecha_factura'])),
            'Descripcion=' . ($factura['area_nombre'] ?? ''),
            'Fecharec=',
            'ImporteMC=' . number_format($total, 2, '.', ''),
            'CuentaMC=' . ($factura['cuentaversat'] ?? ''),
            '[Contrapartidas]',
            'Concepto=107',
            'Importe=' . number_format($total, 2, '.', ''),
            '{',
            '900011008  |CUP|' . number_format($total, 2, '.', ''),
            '}',
        ];

        return $this->response
            ->setHeader('Content-Type', 'text/plain; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $factura['numero_factura'] . '.obl"')
            ->setBody(implode("\n", $lines));
    }

    private function saveFactura(): int
    {
        $db = db_connect();
        $db->transStart();

        $fecha = $this->request->getPost('fecha_factura') ?: date('Y-m-d');
        $year = (int) date('Y', strtotime((string) $fecha));
        $estadoNoFirmada = (new EstadoFacturaModel())->where('LOWER(nombre)', 'no firmada')->first();

        $facturaId = (new FacturaModel())->insert([
            'numero_factura' => $this->nextFacturaNumero($year),
            'fecha_factura'  => $fecha,
            'area_venta_id'  => (int) $this->request->getPost('area_venta_id'),
            'cliente_id'     => (int) $this->request->getPost('cliente_id'),
            'observaciones'  => $this->request->getPost('observaciones'),
            'estado_id'      => (int) ($estadoNoFirmada['id'] ?? 1),
            'created_by'     => current_user()['id'],
        ]);

        $this->saveItems($facturaId);

        $db->transComplete();

        return (int) $facturaId;
    }

    private function saveItems(int $facturaId): void
    {
        $actividadIds = $this->request->getPost('actividad_id') ?? [];
        $cantidades   = $this->request->getPost('cantidad') ?? [];
        $actividadModel = new ActividadModel();
        $itemModel = new FacturaItemModel();

        foreach ($actividadIds as $idx => $actividadId) {
            $actividadId = (int) $actividadId;
            $cantidad    = (int) ($cantidades[$idx] ?? 0);
            if ($actividadId <= 0 || $cantidad <= 0) {
                continue;
            }

            $actividad = $actividadModel->find($actividadId);
            if (! $actividad) {
                continue;
            }

            $precio  = (float) $actividad['precio'];
            $importe = $precio * $cantidad;

            $itemModel->insert([
                'factura_id'   => $facturaId,
                'actividad_id' => $actividadId,
                'cantidad'     => $cantidad,
                'precio'       => $precio,
                'importe'      => $importe,
            ]);
        }
    }

    private function nextFacturaNumero(int $year): string
    {
        $rows = (new FacturaModel())->like('numero_factura', $year . '-', 'after')->findAll();
        $max = 0;
        foreach ($rows as $row) {
            $parts = explode('-', (string) $row['numero_factura']);
            if (isset($parts[1]) && is_numeric($parts[1])) {
                $max = max($max, (int) $parts[1]);
            }
        }

        return $year . '-' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }

    private function buildShowData(int $id): array
    {
        $factura = (new FacturaModel())
            ->select('facturas.*, clientes.nombre as cliente_nombre, clientes.clienteversat, clientes.cuentaversat, areas_venta.nombre as area_nombre, areas_venta.centrocosto, estados_factura.nombre as estado_nombre')
            ->join('clientes', 'clientes.id = facturas.cliente_id')
            ->join('areas_venta', 'areas_venta.id = facturas.area_venta_id')
            ->join('estados_factura', 'estados_factura.id = facturas.estado_id')
            ->find($id);

        $items = (new FacturaItemModel())
            ->select('factura_items.*, actividades.codigo, actividades.actividad')
            ->join('actividades', 'actividades.id = factura_items.actividad_id')
            ->where('factura_id', $id)
            ->findAll();

        return [
            'factura' => $factura,
            'items'   => $items,
            'total'   => array_sum(array_map(static fn($it) => (float) $it['importe'], $items)),
            'empresa' => model('EmpresaModel')->first(),
        ];
    }
}


