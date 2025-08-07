<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSuppliersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT',    'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR','constraint' => 20, 'unique' => true],
            'name'       => ['type' => 'VARCHAR','constraint' => 100],
            'phone'      => ['type' => 'VARCHAR','constraint' => 20],
            'address'    => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME','null' => true],
            'updated_at' => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('suppliers');
    }

    public function down()
    {
        $this->forge->dropTable('suppliers');
    }
}
