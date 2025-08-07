<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRequestItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true, 'auto_increment' => true],
            'request_id'  => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'item_id'     => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'quantity'    => ['type' => 'INT',    'constraint' => 9],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('request_id', 'requests', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('item_id', 'items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('request_items');
    }

    public function down()
    {
        $this->forge->dropTable('request_items');
    }
}
