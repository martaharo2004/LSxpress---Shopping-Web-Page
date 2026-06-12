<?php

namespace App\Models;

use CodeIgniter\Model;

class product_Model extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['name', 'description', 'brand', 'category', 'image', 'price'];
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
