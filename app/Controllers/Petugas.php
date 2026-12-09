<?php

namespace App\Controllers;

use App\Models\PetugasModel;
use App\Models\PelangganModel;

class Petugas extends BaseController
{
    protected $petugasModel;

    public function __construct()
    {
        $this->petugasModel = new PetugasModel();
    }

    // Tampilkan semua data
    public function index()
    {
        $model = new PelangganModel();

        $data['pelanggan'] = $model->orderBy('id_pelanggan', 'ASC')->findAll();
        $data['menunggu']  = $model->where('status', 'menunggu')->countAllResults();
        $data['diperiksa'] = $model->where('status', 'diperiksa')->countAllResults();
        $data['selesai']   = $model->where('status', 'selesai')->countAllResults();

        return view('petugas/index', $data);
    }

    // Form tambah data
    public function create()
    {
        return view('petugas/create');
    }

    // Simpan data baru
    public function store()
    {
        $this->petugasModel->insert([
            'role'     => $this->request->getPost('role'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/petugas');
    }

    // Form edit data
    public function edit($id)
    {
        $data['petugas'] = $this->petugasModel->find($id);
        return view('petugas/edit', $data);
    }

    // Simpan perubahan
    public function update($id)
    {
        $data = [
            'role'     => $this->request->getPost('role'),
            'username' => $this->request->getPost('username'),
        ];

        // Password hanya diubah kalau diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->petugasModel->update($id, $data);

        return redirect()->to('/petugas');
    }

    // Hapus data
    public function delete($id)
    {
        $this->petugasModel->delete($id);
        return redirect()->to('/petugas');
    }
}