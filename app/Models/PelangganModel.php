<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'id_pelanggan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_antrian',
        'nama',
        'no_telp',
        'usia',
        'rujukan',
        'status',
        'id_dokter',
        'id_asisten_dokter',
        'diperiksa_oleh',
        'keluhan',
        'hasil_pemeriksaan',
        'kesimpulan',
        'resep',
    ];

    public function generateNoAntrian(): string
    {
        $last = $this->orderBy('id_pelanggan', 'DESC')->first();
        $next = $last ? ((int) substr($last['no_antrian'], 1)) + 1 : 1;

        return 'A' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}