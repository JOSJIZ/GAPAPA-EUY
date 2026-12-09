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

    // Hapus pelanggan
    public function delete($id)
    {
        if (!$this->pelangganModel->find($id)) {
            return redirect()->to('/pelanggan')->with('error', 'Data pelanggan tidak ditemukan');
        }

        $this->pelangganModel->delete($id);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus');
    }
}