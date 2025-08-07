<?php
// app/Models/ItemsModel.php
namespace App\Models;

use CodeIgniter\Model;

class ItemsModel extends Model
{
    protected $table      = 'items';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'name',
        'unit_id',
        'category_id',
        'current_stock',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}