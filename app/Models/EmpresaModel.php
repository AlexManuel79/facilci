<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table         = 'empresas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'nombre',
        'codigo_reeup',
        'codigo_nit',
        'cuenta_bancaria_cup',
        'titular_cuenta_bancaria',
        'direccion_postal',
        'correo_electronico',
        'telefonos',
        'portal_web',
        'logo',
    ];
}
