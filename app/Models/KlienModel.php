<?php

namespace App\Models;

use CodeIgniter\Model;

class KlienModel extends Model
{
    protected $table            = 'klien';
    protected $primaryKey       = 'id';
    // Perbarui allowedFields
    protected $allowedFields    = [
        'nama_klien', 'alamat_los', 'no_whatsapp', 'paket_id', 'jumlah_cctv', 
        'tanggal_aktif', 'keterangan', 'status_berlangganan'
    ];

    // Perbarui aturan validasi
    protected $validationRules = [
        'nama_klien'        => 'required|min_length[3]',
        'alamat_los'        => 'required',
        'paket_id'          => 'required|integer',
        'tanggal_aktif'     => 'required|valid_date', // Tanggal aktif sekarang wajib
        'status_berlangganan' => 'required'
    ];

    protected $validationMessages = [
        'nama_klien' => [
            'required' => 'Nama klien wajib diisi.'
        ],
        'paket_id' => [
            'required' => 'Paket wajib dipilih.'
        ],
        'tanggal_aktif' => [
            'required' => 'Tanggal aktif wajib diisi.'
        ]
    ];
    
    public function getKlienWithPaket()
    {
        return $this->select('klien.*, paket.nama_paket')
                    ->join('paket', 'paket.id = klien.paket_id', 'left');
    }
}
