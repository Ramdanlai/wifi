<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id';
    
    // INI BAGIAN PENTING: Tanpa ini, .save() tidak akan berfungsi
    protected $allowedFields    = ['tagihan_id', 'petugas_id', 'tanggal_bayar', 'metode_pembayaran'];

    // Fungsi untuk laporan pendapatan petugas (digunakan oleh Admin)
    public function getLaporanPendapatan($startDate, $endDate)
    {
        return $this->select('users.nama_lengkap, COUNT(pembayaran.id) as jumlah_transaksi, SUM(tagihan.total_tagihan) as total_pendapatan')
            ->join('users', 'users.id = pembayaran.petugas_id')
            ->join('tagihan', 'tagihan.id = pembayaran.tagihan_id')
            ->where('DATE(pembayaran.tanggal_bayar) >=', $startDate)
            ->where('DATE(pembayaran.tanggal_bayar) <=', $endDate)
            ->groupBy('pembayaran.petugas_id')
            ->orderBy('total_pendapatan', 'DESC')
            ->findAll();
    }

    // METHOD BARU: Mengambil riwayat transaksi untuk satu petugas
    public function getLaporanPetugas($petugasId, $startDate, $endDate)
    {
        return $this->select('pembayaran.tanggal_bayar, klien.nama_klien, tagihan.total_tagihan')
            ->join('tagihan', 'tagihan.id = pembayaran.tagihan_id')
            ->join('klien', 'klien.id = tagihan.klien_id')
            ->where('pembayaran.petugas_id', $petugasId)
            ->where('DATE(pembayaran.tanggal_bayar) >=', $startDate)
            ->where('DATE(pembayaran.tanggal_bayar) <=', $endDate)
            ->orderBy('pembayaran.tanggal_bayar', 'DESC')
            ->findAll();
    }

    // METHOD BARU: Menghitung total pendapatan untuk satu petugas
    public function getTotalPendapatanPetugas($petugasId, $startDate, $endDate)
    {
        return $this->selectSum('tagihan.total_tagihan', 'total')
            ->join('tagihan', 'tagihan.id = pembayaran.tagihan_id')
            ->where('pembayaran.petugas_id', $petugasId)
            ->where('DATE(pembayaran.tanggal_bayar) >=', $startDate)
            ->where('DATE(pembayaran.tanggal_bayar) <=', $endDate)
            ->get()->getRow()->total ?? 0;
    }
}