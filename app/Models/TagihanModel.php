<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table            = 'tagihan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'klien_id', 'bulan_tagihan', 'total_tagihan', 
        'status_pembayaran', 'jatuh_tempo'
    ];

    /**
     * Diperbarui untuk mengambil 'kecepatan' dari tabel paket.
     */
    public function getTagihanWithDetails()
    {
        return $this->select('tagihan.*, klien.nama_klien, klien.alamat_los, klien.jumlah_cctv, paket.nama_paket, paket.kecepatan')
                    ->join('klien', 'klien.id = tagihan.klien_id', 'left')
                    ->join('paket', 'paket.id = klien.paket_id', 'left');
    }

    // Method lain...
    public function getPendapatanBulanan($limit = 6)
    {
        // PERUBAHAN DI SINI: Mencari 'cash' dan 'transfer'
        return $this->select("bulan_tagihan, SUM(total_tagihan) as total")
                    ->whereIn('status_pembayaran', ['cash', 'transfer'])
                    ->groupBy('bulan_tagihan')
                    ->orderBy('bulan_tagihan', 'DESC')
                    ->limit($limit)
                    ->get()
                    ->getResultArray();
    }
}