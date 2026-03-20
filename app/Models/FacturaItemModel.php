<?php

namespace App\Models;

use CodeIgniter\Model;

class FacturaItemModel extends Model
{
    protected $table         = 'factura_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['factura_id', 'actividad_id', 'cantidad', 'precio', 'importe'];
}
