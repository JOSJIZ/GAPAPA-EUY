<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pelanggan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'no_antrian' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'no_telp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'usia' => [
                'type'       => 'INT',
                'constraint' => 3,
                'unsigned'   => true,
            ],
            'rujukan' => [
                'type'       => 'ENUM',
                'constraint' => ['ya', 'tidak'],
                'default'    => 'tidak',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['menunggu', 'diperiksa', 'selesai'],
                'default'    => 'menunggu',
            ],
        ]);

        $this->forge->addKey('id_pelanggan', true);
        $this->forge->createTable('pelanggan');
    }

    public function down()
    {
        $this->forge->dropTable('pelanggan');
    }
}