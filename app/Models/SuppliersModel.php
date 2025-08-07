<?php
// app/Models/SuppliersModel.php
namespace App\Models;

use CodeIgniter\Model;

class SuppliersModel extends Model
{
    protected $table      = 'suppliers';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'code',
        'name',
        'phone',
        'address',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}