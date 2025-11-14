<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;

class Laporan extends BaseController
{
    protected $tagihanModel;
    protected $pembayaranModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    // Laporan status pembayaran klien (dengan logika cash/transfer)
    public function pembayaran()
    {
        $bulan = $this->request->getGet('bulan') ?? date('Y-m');

        // Query utama
        $query = $this->tagihanModel->db->table('tagihan')
                    ->select('tagihan.*, klien.nama_klien, klien.alamat_los, klien.jumlah_cctv, paket.nama_paket')
                    ->join('klien', 'klien.id = tagihan.klien_id', 'left')
                    ->join('paket', 'paket.id = klien.paket_id', 'left')
                    ->where('bulan_tagihan', $bulan);

        // --- PERUBAHAN LOGIKA RINGKASAN ---
        // 1. Ambil total Pemasukan (Cash)
        $pendapatanCash = (clone $query)->where('status_pembayaran', 'cash')->selectSum('total_tagihan', 'total')->get()->getRow()->total ?? 0;
        // 2. Ambil total Pemasukan (Transfer)
        $pendapatanTransfer = (clone $query)->where('status_pembayaran', 'transfer')->selectSum('total_tagihan', 'total')->get()->getRow()->total ?? 0;
        // 3. Ambil total Tunggakan
        $tunggakan = (clone $query)->where('status_pembayaran', 'belum_bayar')->selectSum('total_tagihan', 'total')->get()->getRow()->total ?? 0;
        // --- AKHIR PERUBAHAN ---

        $data = [
            'title'              => 'Laporan Pembayaran',
            'sidebar'            => 'layout/admin_sidebar',
            'tagihan'            => $query->get()->getResult('array'), // Mengambil semua hasil
            'pager'              => null, // Pager dinonaktifkan
            'bulan_terpilih'     => $bulan,
            'pendapatanCash'     => $pendapatanCash,     // Kirim data baru
            'pendapatanTransfer' => $pendapatanTransfer, // Kirim data baru
            'tunggakan'          => $tunggakan,
        ];
        
        return view('admin/laporan/pembayaran', $data);
    }

    // Laporan pendapatan per petugas
    public function petugas()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        $laporan = $this->pembayaranModel->getLaporanPendapatan($startDate, $endDate);

        $data = [
            'title'       => 'Laporan Pendapatan Petugas',
            'sidebar'     => 'layout/admin_sidebar',
            'laporan'     => $laporan,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
        ];
        return view('admin/laporan/petugas', $data);
    }
}