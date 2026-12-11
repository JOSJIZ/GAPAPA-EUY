<?php

namespace App\Controllers;
 
use App\Models\PelangganModel;
 
class Daftar extends BaseController
{
    public function store()
    {
        $rules = [
            'nama'    => 'required|max_length[100]',
            'no_telp' => 'required|max_length[20]',
            'usia'    => 'required|integer|greater_than[-1]|less_than[151]',
            'rujukan' => 'required|in_list[ya,tidak]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new PelangganModel();

        $id = $model->insert([
            'no_antrian' => $model->generateNoAntrian(),
            'nama'       => $this->request->getPost('nama'),
            'no_telp'    => $this->request->getPost('no_telp'),
            'usia'       => $this->request->getPost('usia'),
            'rujukan'    => $this->request->getPost('rujukan'),
            'status'     => 'menunggu',
        ]);

        session()->set('id_pelanggan', $id);

        return redirect()->to('/antrian');
    }

    public function antrian()
    {
        $id = session()->get('id_pelanggan');

        if (!$id) {
            return redirect()->to('/');
        }

        $pelanggan = (new PelangganModel())->find($id);

        if (!$pelanggan) {
            session()->remove('id_pelanggan');
            return redirect()->to('/');
        }

        return view('daftar/antrian', ['pelanggan' => $pelanggan]);
    }
}