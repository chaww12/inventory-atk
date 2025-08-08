<?php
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
    protected $updatedField  = 'updated_at'; 

    public function getGoodsWithSupplierAndItem()
    {
        return $this->db->table($this->table)
            ->select('incoming_goods.*, items.name as item_name, suppliers.name as supplier_name')
            ->join('items', 'items.id = incoming_goods.item_id')
            ->join('suppliers', 'suppliers.id = incoming_goods.supplier_id')
            ->get()
            ->getResultArray();
    }
}
