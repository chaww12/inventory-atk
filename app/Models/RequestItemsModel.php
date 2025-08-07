<?php
// app/Models/RequestItemsModel.php
namespace App\Models;

use CodeIgniter\Model;

class RequestItemsModel extends Model
{
    protected $table      = 'request_items';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'request_id',
        'item_id',
        'quantity',
    ];

    public function getItemsWithDetails($requestId)
    {
        return $this->db->table('request_items')
            ->select('request_items.*, items.name as item_name') 
            ->join('items', 'items.id = request_items.item_id')
            ->where('request_items.request_id', $requestId)
            ->get()->getResultArray();
    }
}
