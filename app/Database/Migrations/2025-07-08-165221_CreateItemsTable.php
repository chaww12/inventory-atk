<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR','constraint' => 100],
            'unit_id'        => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'category_id'    => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'current_stock'  => ['type' => 'INT',    'constraint' => 9,  'default' => 0],
            'created_at'     => ['type' => 'DATETIME','null' => true],
            'updated_at'     => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('unit_id', 'units', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('items');
    }

    public function down()
    {
        $this->forge->dropTable('items');
    }
}
