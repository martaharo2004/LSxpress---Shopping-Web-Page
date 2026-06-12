<?php

namespace App\Models;

use CodeIgniter\Model;

class cart_Item_Model extends Model
{
    protected $table      = 'cart_items';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    // Define the fields that can be set via mass assignment
    protected $allowedFields = ['user_id', 'product_id', 'quantity'];

    // The cart_items table doesn't have created/updated timestamp fields by default
    protected $useTimestamps = false;

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}