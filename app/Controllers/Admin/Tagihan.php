<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
use App\Models\KlienModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Tagihan extends BaseController
{
    // ... (method __construct, index, generate, exportPdf biarkan sama)
    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->klienModel = new KlienModel();
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('Y-m');
        $tagihanBulanIniAda = $this->tagihanModel->where('bulan_tagihan', date('Y-m'))->countAllResults() > 0;

        $data = [
            'title'               => 'Tagihan Bulanan',
            'sidebar'             => 'layout/admin_sidebar',
            'tagihan'             => $this->tagihanModel->getTagihanWithDetails()->where('bulan_tagihan', $bulan)->paginate(20, 'tagihan'),
            'pager'               => $this->tagihanModel->pager,
            'bulan_terpilih'      => $bulan,
            'tagihanBulanIniAda'  => $tagihanBulanIniAda,
        ];

        return view('admin/tagihan/index', $data);
    }
    
    public function generate()
    {
        $bulanIni = date('Y-m');
        $akhirBulanIni = date('Y-m-t'); // Mendapatkan tanggal terakhir di bulan ini

        // Cek apakah tagihan sudah ada
        $existingTagihan = $this->tagihanModel->where('bulan_tagihan', $bulanIni)->countAllResults();
        if ($existingTagihan > 0) {
            return redirect()->to('/admin/tagihan')->with('error', 'Tagihan untuk bulan ini sudah pernah dibuat!');
        }

        // Ambil klien yang berstatus 'aktif' DAN tanggal aktifnya adalah sebelum atau sama dengan akhir bulan ini
        $klienAktif = $this->klienModel
            ->select('klien.*, paket.harga_paket, paket.harga_per_cctv')
            ->join('paket', 'paket.id = klien.paket_id')
            ->where('status_berlangganan', 'aktif')
            ->where('tanggal_aktif <=', $akhirBulanIni)
            ->findAll();

        $dataUntukInsert = [];

        foreach ($klienAktif as $klien) {
            // Cek apakah klien ini sudah punya tagihan untuk bulan ini (double check)
            $sudahAdaTagihan = $this->tagihanModel
                ->where('klien_id', $klien['id'])
                ->where('bulan_tagihan', $bulanIni)
                ->countAllResults() > 0;

            if ($sudahAdaTagihan) {
                continue; // Lewati jika sudah ada
            }

            // Logika perhitungan tetap sama
            $tagihanPokok = $klien['harga_paket'] + ($klien['jumlah_cctv'] * $klien['harga_per_cctv']);
            $tunggakan = $this->tagihanModel
                ->where('klien_id', $klien['id'])
                ->where('status_pembayaran', 'belum_bayar')
                ->selectSum('total_tagihan', 'total')
                ->get()->getRow()->total ?? 0;
            $totalTagihan = $tagihanPokok + $tunggakan;
            
            $dataUntukInsert[] = [
                'klien_id'          => $klien['id'],
                'bulan_tagihan'     => $bulanIni,
                'total_tagihan'     => $totalTagihan,
                'status_pembayaran' => 'belum_bayar',
                'jatuh_tempo'       => date('Y-m-10'),
            ];
        }

        if (!empty($dataUntukInsert)) {
            $this->tagihanModel->insertBatch($dataUntukInsert);
            return redirect()->to('/admin/tagihan')->with('success', 'Tagihan bulan ' . $bulanIni . ' berhasil digenerate untuk ' . count($dataUntukInsert) . ' klien.');
        }

        return redirect()->to('/admin/tagihan')->with('info', 'Tidak ada klien aktif yang perlu dibuatkan tagihan.');
    }

    // METHOD BARU UNTUK MANIPULASI WAKTU
    public function generateManual()
    {
        $bulanManual = $this->request->getPost('bulan_manual');

        if (!$bulanManual) {
            return redirect()->to('/admin/tagihan')->with('error', 'Silakan pilih bulan untuk generate manual.');
        }
        
        $akhirBulanManual = date('Y-m-t', strtotime($bulanManual . '-01'));

        // Selebihnya, logikanya sama persis dengan method generate()
        $existingTagihan = $this->tagihanModel->where('bulan_tagihan', $bulanManual)->countAllResults();
        if ($existingTagihan > 0) {
            return redirect()->to('/admin/tagihan')->with('error', 'Tagihan untuk bulan ' . $bulanManual . ' sudah pernah dibuat!');
        }

        $klienAktif = $this->klienModel
            ->select('klien.*, paket.harga_paket, paket.harga_per_cctv')
            ->join('paket', 'paket.id = klien.paket_id')
            ->where('status_berlangganan', 'aktif')
            ->where('tanggal_aktif <=', $akhirBulanManual)
            ->findAll();

        $dataUntukInsert = [];
        foreach ($klienAktif as $klien) {
            $tagihanPokok = $klien['harga_paket'] + ($klien['jumlah_cctv'] * $klien['harga_per_cctv']);
            $tunggakan = $this->tagihanModel
                ->where('klien_id', $klien['id'])
                ->where('status_pembayaran', 'belum_bayar')
                ->selectSum('total_tagihan', 'total')
                ->get()->getRow()->total ?? 0;
            $totalTagihan = $tagihanPokok + $tunggakan;

            $dataUntukInsert[] = [
                'klien_id' => $klien['id'],
                'bulan_tagihan' => $bulanManual,
                'total_tagihan' => $totalTagihan,
                'status_pembayaran' => 'belum_bayar',
                'jatuh_tempo' => date('Y-m-10', strtotime($bulanManual . '-01')),
            ];
        }

        if (!empty($dataUntukInsert)) {
            $this->tagihanModel->insertBatch($dataUntukInsert);
            return redirect()->to('/admin/tagihan?bulan=' . $bulanManual)->with('success', 'Tagihan bulan ' . $bulanManual . ' berhasil digenerate (manual).');
        }

        return redirect()->to('/admin/tagihan')->with('info', 'Tidak ada klien aktif yang perlu dibuatkan tagihan.');
    }

    public function exportPdf($bulan)
    {
        $tagihanData = $this->tagihanModel
                            ->getTagihanWithDetails()
                            ->where('bulan_tagihan', $bulan)
                            ->findAll();
        $data = [
            'title'   => 'Laporan Tagihan ' . $bulan,
            'tagihan' => $tagihanData,
            'bulan'   => $bulan,
        ];
        
        $html = view('admin/tagihan/pdf_template', $data);
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('laporan-tagihan-'.$bulan.'.pdf', ['Attachment' => 1]);
        exit();
    }
}

