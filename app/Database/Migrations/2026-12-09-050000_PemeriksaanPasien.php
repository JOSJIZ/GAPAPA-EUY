<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PemeriksaanPasien extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pelanggan', [
            'id_dokter' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'status',
            ],
            'id_asisten_dokter' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id_dokter',
            ],
            'diperiksa_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id_asisten_dokter',
            ],
            'keluhan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'diperiksa_oleh',
            ],
            'hasil_pemeriksaan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'keluhan',
            ],
            'kesimpulan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'hasil_pemeriksaan',
            ],
            'resep' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'kesimpulan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pelanggan', [
            'resep',
            'kesimpulan',
            'hasil_pemeriksaan',
            'keluhan',
            'diperiksa_oleh',
            'id_asisten_dokter',
            'id_dokter',
        ]);
    }
}
