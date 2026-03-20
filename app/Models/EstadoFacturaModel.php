<?php

namespace App\Models;

use CodeIgniter\Model;

class EstadoFacturaModel extends Model
{
    protected $table         = 'estados_factura';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['nombre'];
}
