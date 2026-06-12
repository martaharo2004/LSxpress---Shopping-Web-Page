<?php

namespace App\Models;

use CodeIgniter\Model;

class user_Model extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['email', 'password', 'money', 'createdAt', 'updatedAt'];

    protected $useTimestamps = true;
    protected $createdField  = 'createdAt';
    protected $updatedField  = 'updatedAt';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function isRegistered(string $email): bool {
        return $this->where('LOWER(email)', strtolower($email))->countAllResults() > 0;
    }
}
