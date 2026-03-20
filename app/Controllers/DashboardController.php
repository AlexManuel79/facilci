<?php

namespace App\Controllers;

use App\Models\AreaVentaModel;
use App\Models\ClienteModel;
use App\Models\EstadoFacturaModel;
use App\Models\FacturaModel;
use App\Models\PlanModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $year  = (int) date('Y');
        $month = (int) date('n');

        $clienteModel = new ClienteModel();
        $facturaModel = new FacturaModel();
        $planModel    = new PlanModel();
        $areaModel    = new AreaVentaModel();
        $estadoModel  = new EstadoFacturaModel();

        $totalClients = $clienteModel->where('activo', 1)->countAllResults();
        $totalInvoices = $facturaModel->where('strftime("%Y", fecha_factura)', (string) $year)->countAllResults();
        $invoicesThisMonth = $facturaModel
            ->where('strftime("%Y", fecha_factura)', (string) $year)
            ->where('strftime("%m", fecha_factura)', str_pad((string) $month, 2, '0', STR_PAD_LEFT))
            ->countAllResults();

        $signed = $estadoModel->where('LOWER(nombre)', 'firmada')->first();
        $paid   = $estadoModel->where('LOWER(nombre)', 'pagada')->first();
        $noFirmada = $estadoModel->where('LOWER(nombre)', 'no firmada')->first();

        $signedCount = 0;
        $signedTotal = 0.0;
        if ($signed) {
            $signedCount = $facturaModel->where('estado_id', $signed['id'])->countAllResults();
            $signedTotal = (float) $this->sumFacturaImporteByEstado((int) $signed['id']);
        }

        $salesTotal = 0.0;
        if ($noFirmada) {
            $salesTotal = (float) $this->sumFacturaImporteExcludingEstado((int) $noFirmada['id'], $year);
        }

        $daysElapsed = (int) date('z') + 1;
        $cicloCobro  = 0;
        if ($salesTotal > 0) {
            $cicloCobro = (int) (($signedTotal / $salesTotal) * $daysElapsed);
        }

        $areas = $areaModel->orderBy('nombre')->findAll();
        $rows  = [];
        $totals = [
            'plan_mensual' => 0.0,
            'real_mes' => 0.0,
            'plan_acumulado' => 0.0,
            'real_acumulado' => 0.0,
            'plan_anual' => 0.0,
            'real_anual' => 0.0,
        ];

        foreach ($areas as $area) {
            $areaId = (int) $area['id'];
            $planMensual = (float) ($planModel->selectSum('plan')->where(['area_venta_id' => $areaId, 'anno' => $year, 'mes' => $month])->first()['plan'] ?? 0);
            $planAcum    = (float) ($planModel->selectSum('plan')->where('area_venta_id', $areaId)->where('anno', $year)->where('mes <=', $month)->first()['plan'] ?? 0);
            $planAnual   = (float) ($planModel->selectSum('plan')->where(['area_venta_id' => $areaId, 'anno' => $year])->first()['plan'] ?? 0);

            $realMes = (float) $this->sumFacturaImporteByArea($areaId, $year, $month, $noFirmada['id'] ?? null);
            $realAnual = (float) $this->sumFacturaImporteByArea($areaId, $year, null, $noFirmada['id'] ?? null, $month);

            $rows[] = [
                'area' => $area['nombre'],
                'plan_mensual' => $planMensual,
                'real_mes' => $realMes,
                'cumplimiento' => $planMensual > 0 ? ($realMes / $planMensual) * 100 : 0,
                'plan_acumulado' => $planAcum,
                'real_acumulado' => $realAnual,
                'plan_anual' => $planAnual,
                'real_anual' => $realAnual,
                'cumplimiento_acum' => $planAcum > 0 ? ($realAnual / $planAcum) * 100 : 0,
                'cumplimiento_anual' => $planAnual > 0 ? ($realAnual / $planAnual) * 100 : 0,
            ];

            $totals['plan_mensual'] += $planMensual;
            $totals['real_mes'] += $realMes;
            $totals['plan_acumulado'] += $planAcum;
            $totals['real_acumulado'] += $realAnual;
            $totals['plan_anual'] += $planAnual;
            $totals['real_anual'] += $realAnual;
        }

        return view('dashboard/index', [
            'totalClients'      => $totalClients,
            'totalInvoices'     => $totalInvoices,
            'invoicesThisMonth' => $invoicesThisMonth,
            'signedCount'       => $signedCount,
            'signedTotal'       => $signedTotal,
            'cicloCobro'        => $cicloCobro,
            'rows'              => $rows,
            'totals'            => $totals,
            'year'              => $year,
            'month'             => $month,
        ]);
    }

    public function tablaAreasPorMes()
    {
        $mes = (int) ($this->request->getGet('mes') ?: date('n'));
        if ($mes < 1 || $mes > 12) {
            $mes = (int) date('n');
        }

        $year = (int) date('Y');
        $areaModel = new AreaVentaModel();
        $planModel = new PlanModel();
        $estadoNoFirmada = (new EstadoFacturaModel())->where('LOWER(nombre)', 'no firmada')->first();

        $areas = $areaModel->orderBy('nombre')->findAll();
        $rows = [];
        foreach ($areas as $area) {
            $areaId = (int) $area['id'];
            $planMensual = (float) ($planModel->selectSum('plan')->where(['area_venta_id' => $areaId, 'anno' => $year, 'mes' => $mes])->first()['plan'] ?? 0);
            $planAcum    = (float) ($planModel->selectSum('plan')->where('area_venta_id', $areaId)->where('anno', $year)->where('mes <=', $mes)->first()['plan'] ?? 0);
            $planAnual   = (float) ($planModel->selectSum('plan')->where(['area_venta_id' => $areaId, 'anno' => $year])->first()['plan'] ?? 0);

            $realMes = (float) $this->sumFacturaImporteByArea($areaId, $year, $mes, $estadoNoFirmada['id'] ?? null);
            $realAnual = (float) $this->sumFacturaImporteByArea($areaId, $year, null, $estadoNoFirmada['id'] ?? null, $mes);

            $rows[] = [
                'area' => $area['nombre'],
                'plan_mensual' => $planMensual,
                'real_mes' => $realMes,
                'cumplimiento' => $planMensual > 0 ? ($realMes / $planMensual) * 100 : 0,
                'plan_acumulado' => $planAcum,
                'real_acumulado' => $realAnual,
                'plan_anual' => $planAnual,
                'real_anual' => $realAnual,
                'cumplimiento_acum' => $planAcum > 0 ? ($realAnual / $planAcum) * 100 : 0,
                'cumplimiento_anual' => $planAnual > 0 ? ($realAnual / $planAnual) * 100 : 0,
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'mes' => $mes,
            'areas' => $rows,
        ]);
    }

    private function sumFacturaImporteByEstado(int $estadoId): float
    {
        $db = db_connect();
        $row = $db->table('factura_items fi')
            ->selectSum('fi.importe', 'total')
            ->join('facturas f', 'f.id = fi.factura_id')
            ->where('f.estado_id', $estadoId)
            ->get()->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    private function sumFacturaImporteExcludingEstado(int $estadoId, int $year): float
    {
        $db = db_connect();
        $row = $db->table('factura_items fi')
            ->selectSum('fi.importe', 'total')
            ->join('facturas f', 'f.id = fi.factura_id')
            ->where('strftime("%Y", f.fecha_factura)', (string) $year)
            ->where('f.estado_id !=', $estadoId)
            ->get()->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    private function sumFacturaImporteByArea(int $areaId, int $year, ?int $month = null, ?int $excludeEstadoId = null, ?int $monthLte = null): float
    {
        $db = db_connect();
        $builder = $db->table('factura_items fi')
            ->selectSum('fi.importe', 'total')
            ->join('facturas f', 'f.id = fi.factura_id')
            ->where('f.area_venta_id', $areaId)
            ->where('strftime("%Y", f.fecha_factura)', (string) $year);

        if ($month !== null) {
            $builder->where('strftime("%m", f.fecha_factura)', str_pad((string) $month, 2, '0', STR_PAD_LEFT));
        }

        if ($monthLte !== null) {
            $builder->where('CAST(strftime("%m", f.fecha_factura) AS INTEGER) <=', $monthLte);
        }

        if ($excludeEstadoId !== null) {
            $builder->where('f.estado_id !=', $excludeEstadoId);
        }

        $row = $builder->get()->getRowArray();
        return (float) ($row['total'] ?? 0);
    }
}

