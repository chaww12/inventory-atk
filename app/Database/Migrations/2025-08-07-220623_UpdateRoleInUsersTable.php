<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateRoleInUsersTable extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['admin', 'pegawai'],
                'default' => 'pegawai',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['admin', 'user'], 
                'default' => 'user', 
            ]
        ]);
    }
}
