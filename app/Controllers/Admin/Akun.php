<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Akun extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $data = [
            'title'   => 'Manajemen Akun',
            'sidebar' => 'layout/admin_sidebar',
            'users'   => $this->userModel->findAll(),
        ];
        return view('admin/akun/index', $data);
    }

    // Menampilkan form tambah
    public function new()
    {
        $data = [
            'title'   => 'Tambah Akun Baru',
            'sidebar' => 'layout/admin_sidebar',
        ];
        return view('admin/akun/new', $data);
    }

    // Memproses data dari form tambah
    public function create()
    {
        $rules = $this->userModel->getValidationRules();
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => $this->request->getPost('password'),
            'role'         => $this->request->getPost('role'),
        ];
        $this->userModel->save($data);

        return redirect()->to('/admin/akun')->with('success', 'Akun baru berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Akun',
            'sidebar' => 'layout/admin_sidebar',
            'user'    => $this->userModel->find($id),
        ];
        return view('admin/akun/edit', $data);
    }

    // Memproses data dari form edit
    public function update($id)
    {
        $rules = $this->userModel->getValidationRules();
        
        // Mengganti placeholder {id} dengan ID pengguna yang sebenarnya
        // agar validasi is_unique mengabaikan data pengguna itu sendiri.
        $rules['username'] = str_replace('{id}', $id, $rules['username']);

        // Password tidak wajib diisi saat update
        if (!$this->request->getPost('password')) {
            unset($rules['password']);
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
        ];
        
        // Hanya tambahkan password ke array jika diisi
        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/admin/akun')->with('success', 'Akun berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function delete($id)
    {
        // Pencegahan agar pengguna tidak bisa menghapus akunnya sendiri
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/akun')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        
        $this->userModel->delete($id);

        return redirect()->to('/admin/akun')->with('success', 'Akun berhasil dihapus.');
    }
}

