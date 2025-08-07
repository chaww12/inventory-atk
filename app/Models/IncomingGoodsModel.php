<?php
// app/Models/IncomingGoodsModel.php
namespace App\Models;

use CodeIgniter\Model;

class IncomingGoodsModel extends Model
{
    protected $table      = 'incoming_goods';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'item_id',
        'supplier_id',
        'quantity',
        'admin_id',
        'date',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
}