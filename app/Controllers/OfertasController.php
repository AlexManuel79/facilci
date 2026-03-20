<?php

namespace App\Controllers;

use App\Models\ActividadModel;
use App\Models\AreaVentaModel;
use App\Models\ClienteModel;
use App\Models\EstadoFacturaModel;
use App\Models\FacturaItemModel;
use App\Models\FacturaModel;
use App\Models\OfertaItemModel;
use App\Models\OfertaModel;
use Dompdf\Dompdf;

class OfertasController extends BaseController
{
    public function index()
    {
        $ofertas = (new OfertaModel())
            ->select('ofertas.*, areas_venta.nombre as area_nombre, clientes.nombre as cliente_nombre')
            ->join('areas_venta', 'areas_venta.id = ofertas.area_venta_id')
            ->join('clientes', 'clientes.id = ofertas.cliente_id')
            ->orderBy('ofertas.fecha_oferta', 'DESC')
            ->findAll();

        return view('ofertas/index', ['ofertas' => $ofertas]);
    }

    public function create()
    {
        if ($this->request->is('post')) {
            $ofertaId = $this->saveOferta();
            return redirect()->to('/ofertas/' . $ofertaId)->with('success', 'Oferta creada exitosamente.');
        }

        return view('ofertas/form', [
            'oferta'      => null,
            'items'       => [],
            'areas'       => (new AreaVentaModel())->orderBy('nombre')->findAll(),
            'clientes'    => (new ClienteModel())->where('activo', 1)->orderBy('nombre')->findAll(),
            'actividades' => (new ActividadModel())->where('activo', 1)->orderBy('codigo')->findAll(),
            'action'      => '/ofertas/create',
        ]);
    }

    public function edit(int $id)
    {
        $ofertaModel = new OfertaModel();
        $itemModel   = new OfertaItemModel();

        $oferta = $ofertaModel->find($id);
        if (! $oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            $db = db_connect();
            $db->transStart();

            $ofertaModel->update($id, [
                'area_venta_id' => (int) $this->request->getPost('area_venta_id'),
                'cliente_id'    => (int) $this->request->getPost('cliente_id'),
                'observaciones' => $this->request->getPost('observaciones'),
            ]);

            $itemModel->where('oferta_id', $id)->delete();
            $this->saveItems($id, 'oferta');

            $db->transComplete();

            return redirect()->to('/ofertas/' . $id)->with('success', 'Oferta actualizada correctamente.');
        }

        $items = $itemModel
            ->select('oferta_items.*, actividades.codigo, actividades.actividad')
            ->join('actividades', 'actividades.id = oferta_items.actividad_id')
            ->where('oferta_id', $id)
            ->findAll();

        return view('ofertas/form', [
            'oferta'      => $oferta,
            'items'       => $items,
            'areas'       => (new AreaVentaModel())->orderBy('nombre')->findAll(),
            'clientes'    => (new ClienteModel())->where('activo', 1)->orderBy('nombre')->findAll(),
            'actividades' => (new ActividadModel())->where('activo', 1)->orderBy('codigo')->findAll(),
            'action'      => '/ofertas/' . $id . '/edit',
        ]);
    }

    public function show(int $id)
    {
        $oferta = (new OfertaModel())
            ->select('ofertas.*, areas_venta.nombre as area_nombre, clientes.nombre as cliente_nombre')
            ->join('areas_venta', 'areas_venta.id = ofertas.area_venta_id')
            ->join('clientes', 'clientes.id = ofertas.cliente_id')
            ->find($id);

        if (! $oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $items = (new OfertaItemModel())
            ->select('oferta_items.*, actividades.codigo, actividades.actividad')
            ->join('actividades', 'actividades.id = oferta_items.actividad_id')
            ->where('oferta_id', $id)
            ->findAll();

        $total = array_sum(array_map(static fn($it) => (float) $it['importe'], $items));

        return view('ofertas/show', [
            'oferta' => $oferta,
            'items'  => $items,
            'total'  => $total,
            'empresa'=> model('EmpresaModel')->first(),
        ]);
    }

    public function pdf(int $id)
    {
        $html = view('ofertas/pdf', $this->buildShowData($id));
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="oferta_' . $id . '.pdf"')
            ->setBody($dompdf->output());
    }

    public function facturar(int $id)
    {
        $oferta = (new OfertaModel())->find($id);
        if (! $oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = db_connect();
        $db->transStart();

        $facturaModel = new FacturaModel();
        $estado = (new EstadoFacturaModel())->where('LOWER(nombre)', 'no firmada')->first();

        $facturaId = $facturaModel->insert([
            'numero_factura' => $this->nextFacturaNumero((int) date('Y')),
            'fecha_factura'  => date('Y-m-d'),
            'area_venta_id'  => $oferta['area_venta_id'],
            'cliente_id'     => $oferta['cliente_id'],
            'observaciones'  => $oferta['observaciones'],
            'estado_id'      => $estado['id'] ?? 1,
            'created_by'     => current_user()['id'],
        ]);

        $ofertaItems = (new OfertaItemModel())->where('oferta_id', $id)->findAll();
        $facturaItemModel = new FacturaItemModel();
        foreach ($ofertaItems as $item) {
            $facturaItemModel->insert([
                'factura_id'   => $facturaId,
                'actividad_id' => $item['actividad_id'],
                'cantidad'     => $item['cantidad'],
                'precio'       => $item['precio'],
                'importe'      => $item['importe'],
            ]);
        }

        $db->transComplete();

        return redirect()->to('/facturas/' . $facturaId)->with('success', 'Factura creada desde la oferta.');
    }

    private function saveOferta(): int
    {
        $db = db_connect();
        $db->transStart();

        $ofertaId = (new OfertaModel())->insert([
            'numero_oferta' => $this->nextOfertaNumero((int) date('Y')),
            'fecha_oferta'  => date('Y-m-d'),
            'area_venta_id' => (int) $this->request->getPost('area_venta_id'),
            'cliente_id'    => (int) $this->request->getPost('cliente_id'),
            'observaciones' => $this->request->getPost('observaciones'),
            'created_by'    => current_user()['id'],
        ]);

        $this->saveItems($ofertaId, 'oferta');

        $db->transComplete();

        return (int) $ofertaId;
    }

    private function saveItems(int $parentId, string $type): void
    {
        $actividadIds = $this->request->getPost('actividad_id') ?? [];
        $cantidades   = $this->request->getPost('cantidad') ?? [];

        $actividadModel = new ActividadModel();
        $model = $type === 'oferta' ? new OfertaItemModel() : new FacturaItemModel();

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

            $precio = (float) $actividad['precio'];
            $importe = $precio * $cantidad;

            $payload = [
                'actividad_id' => $actividadId,
                'cantidad'     => $cantidad,
                'precio'       => $precio,
                'importe'      => $importe,
            ];

            if ($type === 'oferta') {
                $payload['oferta_id'] = $parentId;
            } else {
                $payload['factura_id'] = $parentId;
            }

            $model->insert($payload);
        }
    }

    private function nextOfertaNumero(int $year): string
    {
        $last = (new OfertaModel())
            ->like('numero_oferta', (string) $year, 'after')
            ->orderBy('numero_oferta', 'DESC')
            ->first();

        $next = 1;
        if ($last) {
            $suffix = substr((string) $last['numero_oferta'], 4);
            if (is_numeric($suffix)) {
                $next = ((int) $suffix) + 1;
            }
        }

        return $year . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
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
        $oferta = (new OfertaModel())
            ->select('ofertas.*, areas_venta.nombre as area_nombre, clientes.nombre as cliente_nombre')
            ->join('areas_venta', 'areas_venta.id = ofertas.area_venta_id')
            ->join('clientes', 'clientes.id = ofertas.cliente_id')
            ->find($id);

        $items = (new OfertaItemModel())
            ->select('oferta_items.*, actividades.codigo, actividades.actividad')
            ->join('actividades', 'actividades.id = oferta_items.actividad_id')
            ->where('oferta_id', $id)
            ->findAll();

        return [
            'oferta' => $oferta,
            'items'  => $items,
            'total'  => array_sum(array_map(static fn($it) => (float) $it['importe'], $items)),
            'empresa'=> model('EmpresaModel')->first(),
        ];
    }
}


