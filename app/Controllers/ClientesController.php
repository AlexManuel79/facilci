<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class ClientesController extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));

        $model = new ClienteModel();
        if ($q !== '') {
            $model->groupStart()
                ->like('nombre', $q)
                ->orLike('numero_contrato', $q)
                ->groupEnd();
        }

        $clientes = $model->orderBy('id', 'DESC')->findAll();

        return view('clientes/index', [
            'clientes' => $clientes,
            'q' => $q,
        ]);
    }

    public function create()
    {
        if ($this->request->is('post')) {
            $data = $this->request->getPost();
            $data['activo'] = $this->request->getPost('activo') ? 1 : 0;

            (new ClienteModel())->insert($data);
            return redirect()->to('/clientes')->with('success', 'Cliente creado exitosamente.');
        }

        return view('clientes/form', [
            'cliente' => null,
            'action' => '/clientes/create',
        ]);
    }

    public function edit(int $id)
    {
        $model = new ClienteModel();
        $cliente = $model->find($id);
        if (! $cliente) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->request->is('post')) {
            if ($this->request->getPost('subir_pdf')) {
                $file = $this->request->getFile('contrato_pdf');
                if ($file && $file->isValid()) {
                    $safeContract = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($cliente['numero_contrato'] ?? 'contrato'));
                    $filename = $safeContract . '.pdf';
                    $file->move(ROOTPATH . 'public/uploads/contratos', $filename, true);
                    $model->update($id, ['contrato_pdf' => 'uploads/contratos/' . $filename]);
                    return redirect()->to('/clientes/' . $id . '/edit')->with('success', 'PDF del contrato subido.');
                }
                return redirect()->to('/clientes/' . $id . '/edit')->with('error', 'No se pudo subir el PDF.');
            }

            $data = $this->request->getPost();
            $data['activo'] = $this->request->getPost('activo') ? 1 : 0;
            $model->update($id, $data);
            return redirect()->to('/clientes')->with('success', 'Cliente actualizado exitosamente.');
        }

        return view('clientes/form', [
            'cliente' => $cliente,
            'action' => '/clientes/' . $id . '/edit',
        ]);
    }

    public function show(int $id)
    {
        $cliente = (new ClienteModel())->find($id);
        if (! $cliente) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('clientes/show', ['cliente' => $cliente]);
    }
}


