<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PetugasSeeder extends Seeder
{
    public function run()
    {
        $petugas = [
            ['role' => 'administrator', 'username' => 'admin', 'password' => 'admin123'],
            ['role' => 'karyawan rumah sakit', 'username' => 'karyawan', 'password' => 'karyawan123'],
            ['role' => 'dokter', 'username' => 'dokter', 'password' => 'dokter123'],
            ['role' => 'asisten dokter', 'username' => 'asisten', 'password' => 'asisten123'],
            ['role' => 'apoteker', 'username' => 'apoteker', 'password' => 'apoteker123'],
        ];

        foreach ($petugas as $row) {
            $exists = $this->db->table('petugas')->where('username', $row['username'])->countAllResults();
            if ($exists === 0) {
                $row['password'] = password_hash($row['password'], PASSWORD_DEFAULT);
                $this->db->table('petugas')->insert($row);
            }
        }
    }
}
