<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
// 'use' statement yang dibutuhkan lebih sedikit sekarang
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Dompdf\Dompdf;
use Dompdf\Options;

class Voucher extends BaseController
{
    protected $tagihanModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
    }

    // Menampilkan halaman utama Cetak Voucher
    public function index()
    {
        $bulanIni = date('Y-m');
        $unpaidBills = $this->tagihanModel
                            ->getTagihanWithDetails()
                            ->where('bulan_tagihan', $bulanIni)
                            ->where('status_pembayaran', 'belum_bayar')
                            ->findAll();

        $data = [
            'title'     => 'Cetak Voucher Tagihan',
            'sidebar'   => 'layout/admin_sidebar',
            'tagihan'   => $unpaidBills,
            'bulanIni'  => $bulanIni
        ];

        return view('admin/voucher/index', $data);
    }

    // Men-generate PDF berisi semua voucher (FIXED FOR v6.0)
    public function generatePdf()
    {
        $bulanIni = date('Y-m');
        $unpaidBills = $this->tagihanModel
                            ->getTagihanWithDetails()
                            ->where('bulan_tagihan', $bulanIni)
                            ->where('status_pembayaran', 'belum_bayar')
                            ->findAll();
        
        // Generate QR Code untuk setiap tagihan
        foreach ($unpaidBills as &$bill) {
            // PERUBAHAN UNTUK VERSI 6.0
            $qrCode = new QrCode((string)$bill['id']); // Langsung buat objek QrCode
            $writer = new PngWriter();
            $result = $writer->write($qrCode);
            
            $bill['qr_code_uri'] = $result->getDataUri();
        }

        $data['tagihan'] = $unpaidBills;

        // Muat view HTML ke dalam variabel
        $html = view('admin/voucher/pdf_template', $data);

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Kirim PDF ke browser
        $dompdf->stream('voucher-tagihan-'.$bulanIni.'.pdf', ['Attachment' => 1]);
        exit();
    }
}