<?php

namespace App\Controllers;

use App\Models\PetugasModel;

class Auth extends BaseController
{
    // Tampilkan form login
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    // Proses login
    public function attempt()
    {
        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $petugas = (new PetugasModel())
            ->where('username', $username)
            ->first();

        $valid = false;
        if ($petugas) {
            $storedPassword = (string) $petugas['password'];
            $passwordInfo = password_get_info($storedPassword);

            if ($passwordInfo['algo'] !== null) {
                $valid = password_verify($password, $storedPassword);
            } else {
                // Kompatibilitas untuk data lama yang masih menyimpan password polos.
                $valid = hash_equals($storedPassword, $password);
            }
        }

        if ($valid) {
            session()->set([
                'logged_in'  => true,
                'id_petugas' => $petugas['id_petugas'],
                'username'   => $petugas['username'],
                'role'       => $petugas['role'],
            ]);

            return redirect()->to('/dashboard');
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