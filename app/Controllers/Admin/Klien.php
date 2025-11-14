<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KlienModel;
use App\Models\PaketModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Klien extends BaseController
{
    protected $klienModel;
    protected $paketModel;

    public function __construct()
    {
        // Memuat helper log agar bisa digunakan di controller ini
        helper('log');
        
        $this->klienModel = new KlienModel();
        $this->paketModel = new PaketModel();
    }

    public function index()
    {
        $statusFilter = $this->request->getGet('status');

        $klienQuery = $this->klienModel->getKlienWithPaket();

        if ($statusFilter && in_array($statusFilter, ['aktif', 'nonaktif'])) {
            $klienQuery->where('klien.status_berlangganan', $statusFilter);
        }

        $data = [
            'title'        => 'Data Master Klien',
            'sidebar'      => 'layout/admin_sidebar',
            'klien'        => $klienQuery->paginate(10, 'klien'),
            'pager'        => $this->klienModel->pager,
            'statusFilter' => $statusFilter
        ];
        return view('admin/klien/index', $data);
    }

    public function new()
    {
        $data = [
            'title'   => 'Tambah Klien Baru',
            'sidebar' => 'layout/admin_sidebar',
            'pakets'  => $this->paketModel->findAll(),
        ];
        return view('admin/klien/new', $data);
    }

    public function create()
    {
        if (!$this->validate($this->klienModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_klien'          => $this->request->getPost('nama_klien'),
            'alamat_los'          => $this->request->getPost('alamat_los'),
            'no_whatsapp'         => $this->request->getPost('no_whatsapp'),
            'paket_id'            => $this->request->getPost('paket_id'),
            'jumlah_cctv'         => $this->request->getPost('jumlah_cctv'),
            'tanggal_aktif'       => $this->request->getPost('tanggal_aktif'),
            'keterangan'          => $this->request->getPost('keterangan'),
            'status_berlangganan' => $this->request->getPost('status_berlangganan'),
        ];
        $this->klienModel->save($data);

        // Pencatatan Log
        log_activity('CREATE', 'Menambahkan klien baru: ' . $data['nama_klien']);

        return redirect()->to('/admin/klien')->with('success', 'Klien baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Data Klien',
            'sidebar' => 'layout/admin_sidebar',
            'klien'   => $this->klienModel->find($id),
            'pakets'  => $this->paketModel->findAll(),
        ];
        return view('admin/klien/edit', $data);
    }

    public function update($id)
    {
        if (!$this->validate($this->klienModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_klien'          => $this->request->getPost('nama_klien'),
            'alamat_los'          => $this->request->getPost('alamat_los'),
            'no_whatsapp'         => $this->request->getPost('no_whatsapp'),
            'paket_id'            => $this->request->getPost('paket_id'),
            'jumlah_cctv'         => $this->request->getPost('jumlah_cctv'),
            'tanggal_aktif'       => $this->request->getPost('tanggal_aktif'),
            'keterangan'          => $this->request->getPost('keterangan'),
            'status_berlangganan' => $this->request->getPost('status_berlangganan'),
        ];
        $this->klienModel->update($id, $data);

        // Pencatatan Log
        log_activity('UPDATE', 'Memperbarui data klien: ' . $data['nama_klien']);

        return redirect()->to('/admin/klien')->with('success', 'Data klien berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Ambil data klien sebelum dihapus untuk log
        $klien = $this->klienModel->find($id);
        if ($klien) {
            $this->klienModel->delete($id);
            // Pencatatan Log
            log_activity('DELETE', 'Menghapus klien: ' . $klien['nama_klien']);
        }

        return redirect()->to('/admin/klien')->with('success', 'Data klien berhasil dihapus.');
    }
    
    // ... sisa method (import, dll) biarkan sama
    public function import()
    {
        $data = [
            'title'   => 'Import Data Klien',
            'sidebar' => 'layout/admin_sidebar',
        ];
        return view('admin/klien/import', $data);
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'nama_klien');
        $sheet->setCellValue('B1', 'alamat_los');
        $sheet->setCellValue('C1', 'no_whatsapp');
        $sheet->setCellValue('D1', 'paket_id');
        $sheet->setCellValue('E1', 'jumlah_cctv');
        $sheet->setCellValue('F1', 'tanggal_aktif (YYYY-MM-DD)');
        $sheet->setCellValue('G1', 'keterangan');
        $sheet->setCellValue('H1', 'status_berlangganan (aktif/nonaktif)');
        
        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_klien.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . urlencode($fileName) . '"');
        $writer->save('php://output');
        exit();
    }
    
    public function processImport()
    {
        $file = $this->request->getFile('excel_file');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = $file->getExtension();
            $reader = ($ext == 'xls') ? new \PhpOffice\PhpSpreadsheet\Reader\Xls() : new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();

            try {
                $spreadsheet = $reader->load($file);
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $dataToInsert = [];
                for ($i = 2; $i <= count($sheet); $i++) {
                    if (empty($sheet[$i]['A'])) continue;

                    $dataToInsert[] = [
                        'nama_klien' => $sheet[$i]['A'],
                        'alamat_los' => $sheet[$i]['B'],
                        'no_whatsapp' => $sheet[$i]['C'],
                        'paket_id' => $sheet[$i]['D'],
                        'jumlah_cctv' => !empty($sheet[$i]['E']) ? $sheet[$i]['E'] : 0,
                        'tanggal_aktif' => $sheet[$i]['F'],
                        'keterangan' => $sheet[$i]['G'],
                        'status_berlangganan' => $sheet[$i]['H'],
                    ];
                }

                if (!empty($dataToInsert)) {
                    $this->klienModel->insertBatch($dataToInsert);
                     // Pencatatan Log
                    log_activity('IMPORT', 'Mengimpor ' . count($dataToInsert) . ' data klien dari file Excel.');
                    
                    return redirect()->to('/admin/klien')->with('success', 'Data klien berhasil diimport.');
                } else {
                    return redirect()->to('/admin/klien/import')->with('error', 'Tidak ada data valid untuk diimport.');
                }
            } catch (\Exception $e) {
                return redirect()->to('/admin/klien/import')->with('error', 'Terjadi error saat impor: ' . $e->getMessage());
            }
        }
        
        return redirect()->to('/admin/klien/import')->with('error', 'Gagal mengunggah file. Pastikan file valid.');
    }
}

