<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarang extends Migration
{
    public function up()
    {
        //BARANG masuk
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'barang_id' => ['type' => 'INT', 'unsigned' => true],
            'jumlah'    => ['type' => 'INT'],
            'tanggal'   => ['type' => 'DATE'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('barang_masuk');
    }

    public function down()
    {
        //
    }
}
