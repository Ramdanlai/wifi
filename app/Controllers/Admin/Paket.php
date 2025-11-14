<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaketModel;

class Paket extends BaseController
{
    protected $paketModel;

    public function __construct()
    {
        $this->paketModel = new PaketModel();
    }

    // Menampilkan daftar paket
    public function index()
    {
        $data = [
            'title'   => 'Manajemen Paket',
            'sidebar' => 'layout/admin_sidebar',
            'paket'   => $this->paketModel->paginate(10, 'paket'), // 10 data per halaman
            'pager'   => $this->paketModel->pager,
        ];
        return view('admin/paket/index', $data);
    }

    // Menampilkan form tambah paket
    public function new()
    {
        $data = [
            'title'   => 'Tambah Paket Baru',
            'sidebar' => 'layout/admin_sidebar',
        ];
        return view('admin/paket/new', $data);
    }

    // Memproses data dari form tambah
    public function create()
    {
        // Validasi data
        if (!$this->validate($this->paketModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data ke database
        $this->paketModel->save([
            'nama_paket'    => $this->request->getPost('nama_paket'),
            'kecepatan'     => $this->request->getPost('kecepatan'),
            'harga_paket'   => $this->request->getPost('harga_paket'),
            'harga_per_cctv'=> $this->request->getPost('harga_per_cctv'),
        ]);

        return redirect()->to('/admin/paket')->with('success', 'Paket berhasil ditambahkan.');
    }

    // Menampilkan form edit paket
    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Paket',
            'sidebar' => 'layout/admin_sidebar',
            'paket'   => $this->paketModel->find($id),
        ];
        return view('admin/paket/edit', $data);
    }

    // Memproses data dari form edit
    public function update($id)
    {
        if (!$this->validate($this->paketModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->paketModel->update($id, [
            'nama_paket'    => $this->request->getPost('nama_paket'),
            'kecepatan'     => $this->request->getPost('kecepatan'),
            'harga_paket'   => $this->request->getPost('harga_paket'),
            'harga_per_cctv'=> $this->request->getPost('harga_per_cctv'),
        ]);

        return redirect()->to('/admin/paket')->with('success', 'Paket berhasil diperbarui.');
    }

    // Menghapus paket
    public function delete($id)
    {
        $this->paketModel->delete($id);
        return redirect()->to('/admin/paket')->with('success', 'Paket berhasil dihapus.');
    }
}