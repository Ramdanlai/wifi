<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;

class Laporan extends BaseController
{
    public function index()
    {
        $pembayaranModel = new PembayaranModel();
        $petugasId = session()->get('user_id');

        // Mengambil filter tanggal dari URL, atau gunakan default bulan ini
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        // Mengambil data dari model
        $laporan = $pembayaranModel->getLaporanPetugas($petugasId, $startDate, $endDate);
        $totalPendapatan = $pembayaranModel->getTotalPendapatanPetugas($petugasId, $startDate, $endDate);

        $data = [
            'title'           => 'Laporan Pendapatan',
            'sidebar'         => 'layout/petugas_sidebar',
            'laporan'         => $laporan,
            'totalPendapatan' => $totalPendapatan,
            'startDate'       => $startDate,
            'endDate'         => $endDate,
        ];

        return view('petugas/laporan', $data);
    }
}
