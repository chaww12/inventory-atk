<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToIncomingGoods extends Migration
{
    public function up()
    {
        $this->forge->addColumn('incoming_goods', [
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,  
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('incoming_goods', 'updated_at');
    }
}
