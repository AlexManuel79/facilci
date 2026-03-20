<?php

namespace App\Controllers;

use App\Models\ActividadModel;

class ActividadesController extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));

        $model = new ActividadModel();
        if ($q !== '') {
            $model->groupStart()
                ->like('codigo', $q)
                ->orLike('actividad', $q)
                ->groupEnd();
        }

        $actividades = $model->orderBy('id', 'DESC')->findAll();

        return view('actividades/index', [
            'actividades' => $actividades,
            'q' => $q,
        ]);
    }

    public function create()
    {
        if ($this->request->is('post')) {
            $data = $this->request->getPost();
            $data['activo'] = $this->request->getPost('activo') ? 1 : 0;
            (new ActividadModel())->insert($data);
            return redirect()->to('/actividades')->with('success', 'Actividad creada exitosamente.');
        }

        return view('actividades/form', [
            'actividad' => null,
            'action' => '/actividades/create',
        ]);
    }

    public function edit(int $id)
    {
        $model = new ActividadModel();
        $actividad = $model->find($id);
        if (! $actividad) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            $data = $this->request->getPost();
            $data['activo'] = $this->request->getPost('activo') ? 1 : 0;
            $model->update($id, $data);
            return redirect()->to('/actividades')->with('success', 'Actividad actualizada exitosamente.');
        }

        return view('actividades/form', [
            'actividad' => $actividad,
            'action' => '/actividades/' . $id . '/edit',
        ]);
    }
}


