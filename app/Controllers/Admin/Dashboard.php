<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $tagihanModel = new TagihanModel();
        
        $bulanTerpilih = $this->request->getGet('bulan');
        
        if (empty($bulanTerpilih)) {
            $bulanTerpilih = date('Y-m');
        }

        $totalCash = $tagihanModel
            ->where('bulan_tagihan', $bulanTerpilih)
            ->where('status_pembayaran', 'cash')
            ->selectSum('total_tagihan', 'total')
            ->get()->getRow()->total ?? 0;

        $totalTransfer = $tagihanModel
            ->where('bulan_tagihan', $bulanTerpilih)
            ->where('status_pembayaran', 'transfer')
            ->selectSum('total_tagihan', 'total')
            ->get()->getRow()->total ?? 0;

        $totalBelumBayar = $tagihanModel
            ->where('bulan_tagihan', $bulanTerpilih)
            ->where('status_pembayaran', 'belum_bayar')
            ->selectSum('total_tagihan', 'total')
            ->get()->getRow()->total ?? 0;

        $pendapatanData = $tagihanModel->getPendapatanBulanan(6);
        
        $chartLabels = [];
        $chartData = [];
        
        $pendapatanData = array_reverse($pendapatanData);

        foreach ($pendapatanData as $row) {
            $date = \DateTime::createFromFormat('Y-m', $row['bulan_tagihan']);
            $chartLabels[] = $date->format('M Y'); 
            $chartData[] = $row['total'];
        }

        $data = [
            'title'           => 'Dashboard Admin',
            'sidebar'         => 'layout/admin_sidebar',
            'bulan_terpilih'  => $bulanTerpilih,
            'totalCash'       => $totalCash,
            'totalTransfer'   => $totalTransfer,
            'totalBelumBayar' => $totalBelumBayar,
            'chartLabels'     => $chartLabels,
            'chartData'       => $chartData,
        ];
        
        return view('admin/dashboard', $data);
    }
}