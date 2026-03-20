<?php

namespace App\Models;

use CodeIgniter\Model;

class OfertaModel extends Model
{
    protected $table         = 'ofertas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = [
        'numero_oferta',
        'fecha_oferta',
        'area_venta_id',
        'cliente_id',
        'observaciones',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
