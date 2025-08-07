<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRequestsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true],
            'request_date'  => ['type' => 'DATETIME'],
            'status'        => ['type' => 'ENUM',   'constraint' => ['pending','confirmed','rejected'], 'default' => 'pending'],
            'admin_id'      => ['type' => 'INT',    'constraint' => 9,  'unsigned' => true, 'null' => true],
            'confirmed_at'  => ['type' => 'DATETIME','null' => true],
            'created_at'    => ['type' => 'DATETIME','null' => true],
            'updated_at'    => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('admin_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('requests');
    }

    public function down()
    {
        $this->forge->dropTable('requests');
    }
}
