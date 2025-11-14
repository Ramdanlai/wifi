<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Voucher Tagihan Wifi</title>
    <style>
        @page { margin: 10px; }
        body { font-family: 'Courier New', Courier, monospace; font-size: 9px; }
        .page-grid { width: 100%; border-collapse: collapse; }
        .grid-cell { width: 33.33%; padding: 5px; vertical-align: top; }
        .receipt-container {
            border: 1px solid #000;
            padding: 10px;
            box-sizing: border-box;
            position: relative;
            height: 250px; /* Memberi tinggi tetap agar layout konsisten */
        }
        .header .company-name { font-size: 11px; font-weight: bold; }
        .info-table { width: 100%; margin: 8px 0; }
        .info-table td { padding: 1px 0; vertical-align: top; }
        .info-table .label { width: 70px; }
        .info-table .colon { width: 5px; }
        .line-item-table { width: 100%; margin-top: 8px; }
        .line-item-table td { padding: 1px 0; }
        .line-item-table .price { text-align: right; }
        .total-section { border-top: 1px solid #000; padding-top: 4px; margin-top: 4px; }
        .total-section .total-label { font-weight: bold; }
        .footer-section {
            position: absolute;
            bottom: 10px;
            left: 10px;
            right: 10px;
            width: calc(100% - 20px);
        }
        .footer-table { width: 100%; }
        .footer-table .qr-cell { width: 60px; vertical-align: middle; }
        .footer-table .qr-cell img { width: 55px; height: 55px; }
        .footer-table .text-cell { vertical-align: middle; font-size: 8px; padding-left: 5px; }
    </style>
</head>
<body>
    <table class="page-grid">
    <?php
        $totalItems = count($tagihan);
        foreach ($tagihan as $key => $t):
            // Buka baris <tr> baru untuk setiap item kelipatan 3 (0, 3, 6, ...)
            if ($key % 3 == 0) {
                echo '<tr>';
            }
    ?>
            <td class="grid-cell">
                <div class="receipt-container">
                    <div class="header">
                        <div>Tgl Cetak : <?= date('d/m/Y') ?></div>
                        <div class="company-name">PT. STAR SOLUSI BERSAMA</div>
                    </div>

                    <hr>

                    <table class="info-table">
                        <tr>
                            <td class="label">NO. INVOICE</td>
                            <td class="colon">:</td>
                            <td><?= date('Ymd') ?>-<?= strtoupper(substr(md5($t['id']), 0, 4)) ?></td>
                        </tr>
                        <tr>
                            <td class="label">PELANGGAN</td>
                            <td class="colon">:</td>
                            <td><?= esc($t['nama_klien']) ?></td>
                        </tr>
                        <tr>
                            <td class="label">TGL BAYAR</td>
                            <td class="colon">:</td>
                            <td><?= date('d/m/Y') ?></td>
                        </tr>
                        <tr>
                            <td class="label">STS BAYAR</td>
                            <td class="colon">:</td>
                            <td><strong>LUNAS</strong></td>
                        </tr>
                    </table>
                    
                    <table class="line-item-table">
                        <tr>
                            <td>Paket <?= esc($t['kecepatan']) ?></td>
                        </tr>
                        <tr>
                            <td>Periode <?= date('F Y', strtotime($t['bulan_tagihan'].'-01')) ?></td>
                            <td class="price"><?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                        </tr>
                    </table>

                    <table class="line-item-table total-section">
                        <tr>
                            <td class="total-label">TOTAL</td>
                            <td class="price total-label"><?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                        </tr>
                    </table>
                    
                    <div class="footer-section">
                        <table class="footer-table">
                            <tr>
                                <td class="qr-cell">
                                    <img src="<?= $t['qr_code_uri'] ?>" alt="QR Code">
                                </td>
                                <td class="text-cell">
                                    Terima kasih. Simpan struk ini sebagai bukti pembayaran yang sah.
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
    <?php
            // Tutup baris </tr> untuk setiap item kelipatan 3 (2, 5, 8, ...) atau jika ini item terakhir
            if ($key % 3 == 2 || $key == $totalItems - 1) {
                // Jika ini item terakhir dan jumlahnya bukan kelipatan 3, tambahkan sel kosong
                if ($key == $totalItems - 1 && ($key + 1) % 3 != 0) {
                    $remaining = 3 - (($key + 1) % 3);
                    for ($i = 0; $i < $remaining; $i++) {
                        echo '<td></td>';
                    }
                }
                echo '</tr>';
            }
        endforeach;
    ?>
    </table>
</body>
</html>

