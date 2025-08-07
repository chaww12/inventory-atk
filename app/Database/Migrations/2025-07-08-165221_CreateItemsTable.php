<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIncomingGoodsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true, 'auto_increment' => true],
            'item_id'     => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'supplier_id' => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'quantity'    => ['type' => 'INT',    'constraint' => 9],
            'admin_id'    => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'date'        => ['type' => 'DATETIME'],
            'created_at'  => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('item_id', 'items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('supplier_id', 'suppliers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('admin_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('incoming_goods');
    }

    public function down()
    {
        $this->forge->dropTable('incoming_goods');
    }
}
