<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
use App\Models\KlienModel;
use App\Models\PembayaranModel; // Pastikan model ini di-use

class Scanner extends BaseController
{
    protected $tagihanModel;
    protected $klienModel;
    protected $pembayaranModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->tagihanModel = new TagihanModel();
        $this->klienModel = new KlienModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Scan QR Code',
            'sidebar' => 'layout/petugas_sidebar',
        ];
        return view('petugas/scanner', $data);
    }

    public function getDetailTagihan($id)
    {
        $tagihan = $this->tagihanModel->getTagihanWithDetails()
                        ->where('tagihan.id', $id)
                        ->first();

        if ($tagihan) {
            // PERUBAHAN LOGIKA: Cek apakah status BUKAN 'belum_bayar'
            if ($tagihan['status_pembayaran'] != 'belum_bayar') {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Tagihan ini sudah dibayar (Status: ' . $tagihan['status_pembayaran'] . ').']);
            }
            return $this->response->setJSON(['status' => 'success', 'data' => $tagihan]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Tagihan tidak ditemukan.']);
    }

    // METHOD YANG DIPERBARUI UNTUK MENANGANI 'CASH' & 'TRANSFER'
    public function konfirmasiPembayaran()
    {
        $json = $this->request->getJSON();
        $tagihanId = $json->tagihan_id;
        $metode = $json->metode; // Menerima 'cash' atau 'transfer'

        // Validasi input
        if (!in_array($metode, ['cash', 'transfer'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Metode pembayaran tidak valid.']);
        }

        $tagihan = $this->tagihanModel->find($tagihanId);
        if (!$tagihan) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tagihan tidak ditemukan.']);
        }
        if ($tagihan['status_pembayaran'] != 'belum_bayar') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tagihan ini sudah lunas.']);
        }

        // 1. Update status di tabel 'tagihan'
        $this->tagihanModel->update($tagihanId, [
            'status_pembayaran' => $metode // Menyimpan 'cash' atau 'transfer'
        ]);

        // 2. Simpan log pembayaran di tabel 'pembayaran'
        $this->pembayaranModel->save([
            'tagihan_id'      => $tagihanId,
            'petugas_id'      => session()->get('user_id'),
            'tanggal_bayar'   => date('Y-m-d H:i:s'),
            'metode_pembayaran' => ucfirst($metode) // Menyimpan 'Cash' atau 'Transfer'
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Pembayaran via ' . $metode . ' berhasil dikonfirmasi.']);
    }
}