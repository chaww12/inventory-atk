<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateRoleInUsersTable extends Migration
{
    public function up()
    {
        // Mengubah kolom 'role' untuk hanya memiliki 'admin' dan 'pegawai' sebagai pilihan
        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['admin', 'pegawai'], // Mengganti 'user' menjadi 'pegawai'
                'default' => 'pegawai', // Set default menjadi 'pegawai'
            ]
        ]);
    }

    public function down()
    {
        // Kembali ke kondisi sebelumnya dengan menambahkan 'user' sebagai pilihan
        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['admin', 'user'], // Menambahkan kembali 'user'
                'default' => 'user', // Set default menjadi 'user'
            ]
        ]);
    }
}
