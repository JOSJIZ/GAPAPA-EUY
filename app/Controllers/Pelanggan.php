<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    // Dashboard petugas: daftar semua pelanggan (urut antrian)
    public function index()
    {
        $data['pelanggan'] = $this->pelangganModel
            ->orderBy('id_pelanggan', 'ASC')
            ->findAll();

        return view('pelanggan/index', $data);
    }

    // Ubah status (menunggu / diperiksa / selesai)
    public function updateStatus($id)
    {
        $role = (string) session()->get('role');
        if (!in_array($role, ['administrator', 'karyawan rumah sakit'], true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses mengubah status antrian.');
        }

        $status = $this->request->getPost('status');

        if (!in_array($status, ['menunggu', 'diperiksa', 'selesai'], true)) {
            return redirect()->to('/pelanggan')->with('error', 'Status tidak valid');
        }

        if (!$this->pelangganModel->find($id)) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan');
        }

        $this->pelangganModel->update($id, ['status' => $status]);

        return redirect()->to('/pelanggan')->with('success', 'Status berhasil diubah');
    }

    // Edit data pelanggan
    public function edit($id)
    {
        $role = (string) session()->get('role');
        if (!in_array($role, ['administrator', 'karyawan rumah sakit'], true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses mengubah data pasien.');
        }

        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            return redirect()->to('/dashboard')->with('error', 'Data pasien tidak ditemukan.');
        }

        return view('pelanggan/edit', ['pelanggan' => $pelanggan]);
    }

    // Update data pelanggan
    public function update($id)
    {
        $role = (string) session()->get('role');
        if (!in_array($role, ['administrator', 'karyawan rumah sakit'], true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses mengubah data pasien.');
        }

        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            return redirect()->to('/dashboard')->with('error', 'Data pasien tidak ditemukan.');
        }

        $this->pelangganModel->update($id, [
            'nama' => (string) $this->request->getPost('nama'),
            'no_telp' => (string) $this->request->getPost('no_telp'),
            'usia' => (int) $this->request->getPost('usia'),
            'rujukan' => (string) $this->request->getPost('rujukan'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Hapus pelanggan
    public function delete($id)
    {
        $role = (string) session()->get('role');
        if (!in_array($role, ['administrator', 'karyawan rumah sakit'], true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses menghapus data pasien.');
        }

        if (!$this->pelangganModel->find($id)) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan');
        }

        $this->pelangganModel->delete($id);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus');
    }
}