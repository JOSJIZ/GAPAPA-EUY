<?php

namespace App\Controllers;

use App\Models\PetugasModel;

class Auth extends BaseController
{
    // Tampilkan form login
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/petugas');
        }

        return view('auth/login');
    }

    // Proses login
    public function attempt()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $petugas = (new PetugasModel())
            ->where('username', $username)
            ->first();

        // Password dibandingkan langsung (tanpa hash)
        if ($petugas && $petugas['password'] === $password) {
            session()->set([
                'logged_in'  => true,
                'id_petugas' => $petugas['id_petugas'],
                'username'   => $petugas['username'],
                'role'       => $petugas['role'],
            ]);

            return redirect()->to('/petugas');
        }

        return redirect()->back()->with('error', 'Username atau password salah');
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}