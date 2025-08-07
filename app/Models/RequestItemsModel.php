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
}
