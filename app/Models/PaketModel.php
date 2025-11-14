<?php

namespace App\Models;

use CodeIgniter\Model;

class PaketModel extends Model
{
    protected $table            = 'paket';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_paket', 'kecepatan', 'harga_paket', 'harga_per_cctv'];

    // Aturan Validasi untuk form
    protected $validationRules = [
        'nama_paket'    => 'required|min_length[3]',
        'harga_paket'   => 'required|numeric',
        'harga_per_cctv' => 'permit_empty|numeric'
    ];

    protected $validationMessages = [
        'nama_paket' => [
            'required' => 'Nama paket wajib diisi.',
            'min_length' => 'Nama paket minimal 3 karakter.'
        ],
        'harga_paket' => [
            'required' => 'Harga paket wajib diisi.',
            'numeric' => 'Harga paket harus berupa angka.'
        ]
    ];
}