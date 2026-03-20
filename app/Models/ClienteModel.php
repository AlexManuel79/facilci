<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table         = 'clientes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'nombre',
        'numero_contrato',
        'fecha_contrato',
        'codigo_reeup',
        'codigo_nit',
        'cuenta_bancaria_cup',
        'direccion_postal',
        'correo_electronico',
        'telefonos',
        'nombre_director',
        'ci_director',
        'nombre_economico',
        'ci_economico',
        'nombre_autorizado1',
        'ci_autorizado1',
        'nombre_autorizado2',
        'ci_autorizado2',
        'nombre_autorizado3',
        'ci_autorizado3',
        'fecha_vencimiento_contrato',
        'contrato_pdf',
        'activo',
        'clienteversat',
        'cuentaversat',
    ];
}
