<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel; // Kita akan buat model ini nanti

class Auth extends BaseController
{
    public function __construct()
    {
        // helper form dan url akan sering kita gunakan
        helper(['form', 'url']);
    }

    public function login()
    {
        // Tampilkan halaman login
        return view('auth/login');
    }

    public function attemptLogin()
    {
        // 1. Validasi input
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke form login dengan pesan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Ambil data dari database
        $userModel = new \App\Models\UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $user = $userModel->where('username', $username)->first();

        // 3. Verifikasi user dan password
        if ($user && password_verify($password, $user['password'])) {
            // Jika user ditemukan dan password cocok
            
            // 4. Set session data
            $sessionData = [
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'       => $user['role'],
                'isLoggedIn' => TRUE
            ];
            session()->set($sessionData);

            // 5. Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/petugas/scan');
            }

        } else {
            // Jika user tidak ditemukan atau password salah
            session()->setFlashdata('error', 'Username atau Password salah.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}