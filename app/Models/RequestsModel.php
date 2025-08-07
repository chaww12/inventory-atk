<?php
// app/Models/RequestsModel.php
namespace App\Models;

use CodeIgniter\Model;

class RequestsModel extends Model
{
    protected $table      = 'requests';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'request_date',
        'status',
        'admin_id',
        'confirmed_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}