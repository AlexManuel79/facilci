<?php

namespace App\Models;

use CodeIgniter\Model;

class AreaVentaModel extends Model
{
    protected $table         = 'areas_venta';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['nombre', 'centrocosto'];
}
