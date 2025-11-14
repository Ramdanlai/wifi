<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tagihan PT Star Solusi Bersama</title>
    <style>
        /* Font dan Ukuran Dasar untuk Laporan Cetak (Monokrom) */
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 9pt; /* Ukuran dasar dikecilkan */
            color: #000;
            margin: 1cm; /* Margin default diperkecil */
        }

        /* Header Laporan */
        .header { 
            text-align: center; 
            margin-bottom: 10px; /* Margin diperkecil */
            padding-bottom: 5px; /* Padding diperkecil */
            border-bottom: 2px solid #000;
        }
        .company-name {
            margin: 0;
            font-size: 11pt; /* Dikecilkan */
            font-weight: bold;
            color: #000;
        }
        h1 { 
            margin: 3px 0 0 0; 
            font-size: 13pt; /* Dikecilkan */
            color: #000;
            font-weight: bold;
            text-transform: uppercase;
        }
        h3 { 
            margin: 2px 0 0 0; 
            font-size: 8pt; /* Dikecilkan */
            color: #000;
            font-style: italic;
        }

        /* Tabel Data */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; /* Margin diperkecil */
        }
        th, td { 
            border: 1px solid #000;
            padding: 4px 6px; /* Padding dikurangi secara signifikan */
            text-align: left; 
            font-size: 8pt; /* Font data tabel dikecilkan */
            line-height: 1.2; /* Ketinggian baris diperketat */
        }
        
        /* Header Tabel */
        thead th { 
            background-color: #ddd;
            color: #000; 
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8pt;
        }

        /* Styling Body */
        tbody tr:nth-child(even) {
            background-color: #f8f8f8; /* Zebrastriping lebih ringan */
        }
        
        /* Styling Kolom Khusus */
        .text-center { text-align: center; }
        .nominal { text-align: right; font-weight: bold; }
        
        /* Status Pembayaran */
        .status-lunas { color: #000; font-weight: bold; } 
        .status-belum-bayar { color: #555; font-weight: bold; font-style: italic; }

        /* Footer Ringkasan */
        .footer-summary {
            margin-top: 15px; /* Margin diperkecil */
            width: 35%; /* Ukuran ringkasan diperkecil agar lebih banyak ruang di kertas */
            margin-left: auto;
            border: 1px solid #000;
        }
        .footer-summary table {
            margin-top: 0;
        }
        .footer-summary th, .footer-summary td {
            border: none;
            padding: 3px 5px; /* Padding sangat minimal */
            font-size: 8pt; /* Font ringkasan dikecilkan */
        }
        .total-label {
            font-weight: bold;
            background-color: #eee;
        }
        .total-value {
            font-weight: bold;
            text-align: right;
            border-top: 1px solid #000;
            border-bottom: 3px double #000;
        }

        /* MEDIA PRINT UNTUK OPTIMALISASI LANDSCAPE */
        @media print {
            @page {
                size: a4 landscape; /* Menganjurkan orientasi landscape A4 */
                margin: 0.5cm; /* Margin kertas minimal */
            }
            body {
                font-size: 7pt; /* Font paling kecil untuk cetak */
                margin: 0;
            }
            th, td {
                padding: 2px 4px; /* Padding minimal */
                font-size: 7pt;
            }
            .footer-summary {
                width: 30%; /* Ringkasan lebih sempit */
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="company-name">PT STAR SOLUSI BERSAMA</p>
        <h1>LAPORAN TAGIHAN BULANAN KLIEN</h1>
        <h3>Periode: <?= esc($bulan) ?></h3>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 30%;">Nama Klien</th>
                <th style="width: 25%;">Paket</th>
                <th style="width: 10%;" class="text-center">Jml CCTV</th>
                <th style="width: 20%;">Total Tagihan</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; $total_tagihan_semua = 0; $total_tagihan_lunas = 0; ?>
            <?php foreach ($tagihan as $t): ?>
            <?php $total_tagihan_semua += $t['total_tagihan']; ?>
            <?php if ($t['status_pembayaran'] == 'lunas') $total_tagihan_lunas += $t['total_tagihan']; ?>
            
            <tr>
                <td class="text-center"><?= $i++ ?></td>
                <td><?= esc($t['nama_klien']) ?></td>
                <td><?= esc($t['nama_paket']) ?></td>
                <td class="text-center"><?= esc($t['jumlah_cctv']) ?></td>
                <td class="nominal">Rp <?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                <td class="text-center <?= $t['status_pembayaran'] == 'lunas' ? 'status-lunas' : 'status-belum-bayar' ?>">
                    <?= $t['status_pembayaran'] == 'lunas' ? 'LUNAS' : 'BELUM BAYAR' ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($tagihan)): ?>
                <tr>
                    <td colspan="6" class="text-center" style="font-style: italic; color: #888; padding: 15px;">
                        Tidak ada data tagihan yang ditemukan untuk periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php 
        // Hitung total tagihan belum lunas
        $total_tagihan_belum_lunas = $total_tagihan_semua - $total_tagihan_lunas;
    ?>
    <table class="footer-summary">
        <tbody>
            <tr>
                <td class="total-label" style="width: 65%;">Total Keseluruhan Tagihan</td>
                <td class="nominal">Rp <?= number_format($total_tagihan_semua, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="total-label">Total Pendapatan (Lunas)</td>
                <td class="nominal">Rp <?= number_format($total_tagihan_lunas, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="total-label">Total Piutang (Belum Bayar)</td>
                <td class="total-value">Rp <?= number_format($total_tagihan_belum_lunas, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
