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

    public function getItemsWithDetails()
    {
        $builder = $this->db->table('items');
        $builder->select('items.id, items.name, items.unit_id, items.category_id, items.current_stock, units.name as unit_name, categories.name as category_name');
        $builder->join('units', 'units.id = items.unit_id');
        $builder->join('categories', 'categories.id = items.category_id');
        return $builder->get()->getResultArray();
    }
}