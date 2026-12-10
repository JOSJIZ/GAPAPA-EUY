<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\PetugasModel;

class Dashboard extends BaseController
{
    private PelangganModel $pelanggan;
    private PetugasModel $petugas;

    public function __construct()
    {
        $this->pelanggan = new PelangganModel();
        $this->petugas = new PetugasModel();
    }

    public function index()
    {
        $role = (string) session()->get('role');
        $all = $this->pelanggan->orderBy('id_pelanggan', 'ASC')->findAll();

        $dokter = $this->petugas->where('role', 'dokter')->findAll();
        $asisten = $this->petugas->where('role', 'asisten dokter')->findAll();
        $daftarPetugas = $this->petugas->orderBy('role', 'ASC')->findAll();

        $data = [
            'pelanggan' => $all,
            'dokter' => $dokter,
            'asisten' => $asisten,
            'petugas' => $daftarPetugas,
            'menunggu' => $this->pelanggan->where('status', 'menunggu')->countAllResults(),
            'diperiksa' => $this->pelanggan->where('status', 'diperiksa')->countAllResults(),
            'selesai' => $this->pelanggan->where('status', 'selesai')->countAllResults(),
        ];

        $view = match ($role) {
            'administrator' => 'Dashboard/admin',
            'karyawan rumah sakit' => 'Dashboard/karyawan',
            'dokter' => 'Dashboard/dokter',
            'asisten dokter' => 'Dashboard/asisten',
            'apoteker' => 'Dashboard/apoteker',
            default => 'Dashboard/karyawan',
        };

        return view($view, $data);
    }

    public function adminMenu(string $menu)
    {
        if ((string) session()->get('role') !== 'administrator') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses tidak diizinkan');
        }

        $allPatients = $this->pelanggan->orderBy('id_pelanggan', 'ASC')->findAll();
        $allStaff = $this->petugas->orderBy('role', 'ASC')->orderBy('username', 'ASC')->findAll();

        $roleMenus = ['dokter', 'asisten-dokter', 'karyawan-rumah-sakit', 'apoteker', 'administrator'];
        $validMenus = array_merge(['ringkasan', 'petugas', 'pasien', 'penugasan', 'pemeriksaan', 'hasil', 'resep'], $roleMenus);
        if (!in_array($menu, $validMenus, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Menu tidak ditemukan');
        }

        $roleMap = [
            'dokter' => 'dokter',
            'asisten-dokter' => 'asisten dokter',
            'karyawan-rumah-sakit' => 'karyawan rumah sakit',
            'apoteker' => 'apoteker',
            'administrator' => 'administrator',
        ];

        $staffByRole = $menu === 'petugas' || $menu === 'ringkasan'
            ? $allStaff
            : (isset($roleMap[$menu]) ? $this->petugas->where('role', $roleMap[$menu])->findAll() : []);

        $patients = $allPatients;
        if ($menu === 'penugasan') {
            $patients = array_filter($allPatients, static fn ($p) => $p['status'] !== 'selesai');
        } elseif ($menu === 'pemeriksaan') {
            $patients = array_filter($allPatients, static fn ($p) => $p['status'] === 'diperiksa');
        } elseif ($menu === 'hasil') {
            $patients = array_filter($allPatients, static fn ($p) => !empty($p['hasil_pemeriksaan']) || !empty($p['kesimpulan']));
        } elseif ($menu === 'resep') {
            $patients = array_filter($allPatients, static fn ($p) => $p['status'] === 'selesai' || !empty($p['resep']));
        }

        return view('Dashboard/admin-menu', [
            'menu' => $menu,
            'petugas' => $allStaff,
            'staffByRole' => $staffByRole,
            'pelanggan' => $patients,
            'dokter' => $this->petugas->where('role', 'dokter')->findAll(),
            'asisten' => $this->petugas->where('role', 'asisten dokter')->findAll(),
            'menunggu' => $this->pelanggan->where('status', 'menunggu')->countAllResults(),
            'diperiksa' => $this->pelanggan->where('status', 'diperiksa')->countAllResults(),
            'selesai' => $this->pelanggan->where('status', 'selesai')->countAllResults(),
        ]);
    }

    public function assign(int $id)
    {
        $this->requireRole(['administrator', 'karyawan rumah sakit']);

        $idDokter = $this->request->getPost('id_dokter');
        $idAsisten = $this->request->getPost('id_asisten_dokter');

        if (empty($idDokter) && empty($idAsisten)) {
            return redirect()->back()->with('error', 'Pilih dokter atau asisten dokter terlebih dahulu.');
        }

        if (!empty($idDokter) && !empty($idAsisten)) {
            return redirect()->back()->with('error', 'Pilih salah satu: dokter atau asisten dokter.');
        }

        $pemeriksaId = (int) (!empty($idDokter) ? $idDokter : $idAsisten);
        $pemeriksaRole = !empty($idDokter) ? 'dokter' : 'asisten dokter';
        $pemeriksa = $this->petugas
            ->where('id_petugas', $pemeriksaId)
            ->where('role', $pemeriksaRole)
            ->first();

        if (!$pemeriksa) {
            return redirect()->back()->with('error', 'Pemeriksa yang dipilih tidak valid.');
        }

        $update = [
            'status' => 'diperiksa',
            'diperiksa_oleh' => (int) session()->get('id_petugas'),
        ];

        if (!empty($idDokter)) {
            $update['id_dokter'] = (int) $idDokter;
            $update['id_asisten_dokter'] = null;
        } else {
            $update['id_asisten_dokter'] = (int) $idAsisten;
            $update['id_dokter'] = null;
        }

        $this->pelanggan->update($id, $update);
        return redirect()->to('/dashboard')->with('success', 'Pemeriksa berhasil ditentukan dan pasien siap diperiksa.');
    }

    public function exam(int $id)
    {
        $this->requireRole(['dokter', 'asisten dokter']);

        $pasien = $this->pelanggan->find($id);
        if (!$pasien) {
            return redirect()->back()->with('error', 'Data pasien tidak ditemukan.');
        }

        $idPetugas = (int) session()->get('id_petugas');
        $role = (string) session()->get('role');
        $assigned = $role === 'dokter'
            ? (int) ($pasien['id_dokter'] ?? 0) === $idPetugas
            : (int) ($pasien['id_asisten_dokter'] ?? 0) === $idPetugas;

        if (!$assigned) {
            return redirect()->back()->with('error', 'Pasien belum ditugaskan kepada akun Anda.');
        }

        $update = [
            'keluhan' => (string) $this->request->getPost('keluhan'),
            'hasil_pemeriksaan' => (string) $this->request->getPost('hasil_pemeriksaan'),
            'status' => 'diperiksa',
        ];
        if ($this->request->getPost('kesimpulan') !== null) {
            $update['kesimpulan'] = (string) $this->request->getPost('kesimpulan');
        }
        $this->pelanggan->update($id, $update);

        return redirect()->to('/dashboard')->with('success', 'Hasil pemeriksaan berhasil disimpan.');
    }

    public function complete(int $id)
    {
        $this->requireRole(['dokter', 'asisten dokter', 'apoteker', 'administrator']);

        $pasien = $this->pelanggan->find($id);
        if (!$pasien) {
            return redirect()->back()->with('error', 'Data pasien tidak ditemukan.');
        }

        $role = (string) session()->get('role');
        $idPetugas = (int) session()->get('id_petugas');
        if ($role === 'dokter' && (int) ($pasien['id_dokter'] ?? 0) !== $idPetugas) {
            return redirect()->back()->with('error', 'Pasien bukan pasien yang ditugaskan kepada Anda.');
        }
        if ($role === 'asisten dokter' && (int) ($pasien['id_asisten_dokter'] ?? 0) !== $idPetugas) {
            return redirect()->back()->with('error', 'Pasien bukan pasien yang ditugaskan kepada Anda.');
        }

        $data = ['status' => 'selesai'];
        if ($this->request->getPost('kesimpulan') !== null) {
            $data['kesimpulan'] = (string) $this->request->getPost('kesimpulan');
        }
        if ($this->request->getPost('resep') !== null) {
            $data['resep'] = (string) $this->request->getPost('resep');
        }

        $this->pelanggan->update($id, $data);
        return redirect()->to('/dashboard')->with('success', 'Pemeriksaan ditandai selesai.');
    }

    private function requireRole(array $roles): void
    {
        if (!in_array((string) session()->get('role'), $roles, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses tidak diizinkan');
        }
    }
}
