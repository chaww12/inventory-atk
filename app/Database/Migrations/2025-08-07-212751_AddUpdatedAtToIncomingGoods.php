<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToIncomingGoods extends Migration
{
    public function up()
    {
        // Menambahkan kolom `updated_at` ke tabel incoming_goods
        $this->forge->addColumn('incoming_goods', [
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,  // Kolom ini bisa null
            ],
        ]);
    }

    public function down()
    {
        // Menghapus kolom `updated_at` jika migration dibatalkan
        $this->forge->dropColumn('incoming_goods', 'updated_at');
    }
}
