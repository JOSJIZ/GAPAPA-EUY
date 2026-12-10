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
        if ((string) session()->get('role') !== 'administrator') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses tidak diizinkan');
        }

        $role = (string) $this->request->getPost('role');
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $allowedRoles = ['administrator', 'dokter', 'asisten dokter', 'apoteker', 'karyawan rumah sakit'];
        if (!in_array($role, $allowedRoles, true) || $username === '' || $password === '') {
            return redirect()->back()->with('error', 'Data petugas belum lengkap atau role tidak valid.');
        }

        if ($this->petugasModel->where('username', $username)->first()) {
            return redirect()->back()->with('error', 'Username sudah digunakan.');
        }

        $this->petugasModel->insert([
            'role'     => $role,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas berhasil ditambahkan.');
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
        if ((string) session()->get('role') !== 'administrator') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses tidak diizinkan');
        }

        $username = trim((string) $this->request->getPost('username'));
        $role = (string) $this->request->getPost('role');
        $allowedRoles = ['administrator', 'dokter', 'asisten dokter', 'apoteker', 'karyawan rumah sakit'];
        if ($username === '' || !in_array($role, $allowedRoles, true)) {
            return redirect()->back()->with('error', 'Username atau role tidak valid.');
        }

        $duplicate = $this->petugasModel->where('username', $username)->where('id_petugas !=', $id)->first();
        if ($duplicate) {
            return redirect()->back()->with('error', 'Username sudah digunakan.');
        }

        $data = ['role' => $role, 'username' => $username];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $this->petugasModel->update($id, $data);

        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas berhasil diperbarui.');
    }

    // Hapus data
    public function delete($id)
    {
        if ((string) session()->get('role') !== 'administrator') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Akses tidak diizinkan');
        }

        if ((int) session()->get('id_petugas') === (int) $id) {
            return redirect()->back()->with('error', 'Akun yang sedang login tidak boleh dihapus.');
        }

        $this->petugasModel->delete($id);
        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas berhasil dihapus.');
    }
}