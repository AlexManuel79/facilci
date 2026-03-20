<?php

namespace App\Controllers;

use App\Models\AreaVentaModel;
use App\Models\PlanModel;

class PlanesController extends BaseController
{
    public function index()
    {
        $area = $this->request->getGet('area');
        $anno = $this->request->getGet('anno');
        $mes  = $this->request->getGet('mes');

        $model = new PlanModel();
        if ($area) {
            $model->where('area_venta_id', (int) $area);
        }
        if ($anno) {
            $model->where('anno', (int) $anno);
        }
        if ($mes) {
            $model->where('mes', (int) $mes);
        }

        $planes = $model->select('planes.*, areas_venta.nombre as area_nombre')
            ->join('areas_venta', 'areas_venta.id = planes.area_venta_id')
            ->orderBy('planes.anno', 'DESC')
            ->orderBy('planes.mes', 'DESC')
            ->findAll();

        $areas = (new AreaVentaModel())->orderBy('nombre')->findAll();

        return view('planes/index', [
            'planes' => $planes,
            'areas'  => $areas,
            'filtros'=> ['area' => $area, 'anno' => $anno, 'mes' => $mes],
        ]);
    }

    public function create()
    {
        $areas = (new AreaVentaModel())->orderBy('nombre')->findAll();

        if ($this->request->is('post')) {
            $data = [
                'area_venta_id' => (int) $this->request->getPost('area_venta_id'),
                'anno'          => (int) $this->request->getPost('anno'),
                'mes'           => (int) $this->request->getPost('mes'),
                'plan'          => (float) $this->request->getPost('plan'),
            ];

            $model = new PlanModel();
            $exists = $model->where('area_venta_id', $data['area_venta_id'])
                ->where('anno', $data['anno'])
                ->where('mes', $data['mes'])
                ->first();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Ya existe un plan para esa área/año/mes.');
            }

            $model->insert($data);
            return redirect()->to('/planes')->with('success', 'Plan creado exitosamente.');
        }

        return view('planes/form', [
            'plan'   => null,
            'areas'  => $areas,
            'action' => '/planes/create',
        ]);
    }

    public function edit(int $id)
    {
        $model = new PlanModel();
        $plan = $model->find($id);
        if (! $plan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            $model->update($id, ['plan' => (float) $this->request->getPost('plan')]);
            return redirect()->to('/planes')->with('success', 'Plan actualizado exitosamente.');
        }

        return view('planes/form', [
            'plan'   => $plan,
            'areas'  => (new AreaVentaModel())->orderBy('nombre')->findAll(),
            'action' => '/planes/' . $id . '/edit',
        ]);
    }
}


