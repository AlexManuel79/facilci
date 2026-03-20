<?php

namespace App\Models;

use CodeIgniter\Model;

class OfertaItemModel extends Model
{
    protected $table         = 'oferta_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['oferta_id', 'actividad_id', 'cantidad', 'precio', 'importe'];
}
