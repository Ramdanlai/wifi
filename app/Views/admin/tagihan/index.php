<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Manajemen Tagihan Bulanan <i class="fas fa-receipt text-secondary-blue ml-1"></i>
    </h1>
    
    <form action="/admin/tagihan/generate" method="POST" onsubmit="return confirm('Anda yakin ingin men-generate tagihan untuk bulan ini? Proses ini akan membuat tagihan baru untuk semua klien aktif.');">
        <?= csrf_field() ?>
        <button type="submit" 
                class="bg-success-green hover:bg-success-green/80 text-white font-semibold py-3 px-6 rounded-lg 
                       shadow-custom transition-default transform hover:scale-[1.02] flex items-center 
                       disabled:bg-gray-400 disabled:shadow-none disabled:cursor-not-allowed text-sm"
                <?= $tagihanBulanIniAda ? 'disabled' : '' ?>>
            <i class="fas fa-cogs mr-2 text-sm"></i> 
            <?= $tagihanBulanIniAda ? 'Tagihan Bulan Ini Sudah Dibuat' : 'Generate Tagihan Bulan Ini' ?>
        </button>
    </form>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="bg-success-green/10 border-l-4 border-success-green text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-success-green text-xl mr-3"></i>
            <p class="font-semibold text-sm"><?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle text-error-red text-xl mr-3"></i>
            <p class="font-semibold text-sm"><?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="bg-card-white p-6 rounded-xl shadow-custom mb-6 flex flex-col md:flex-row justify-between items-center border border-border-light">
    
    <form action="/admin/tagihan" method="GET" class="flex items-center space-x-4 mb-4 md:mb-0">
        <label for="bulan" class="font-semibold text-text-dark text-sm flex-shrink-0">
            <i class="fas fa-calendar-alt text-secondary-blue mr-1"></i> Tampilkan Bulan:
        </label>
        <input 
            type="month" 
            name="bulan" 
            id="bulan" 
            value="<?= $bulan_terpilih ?>" 
            class="border border-border-light rounded-lg py-2.5 px-4 shadow-custom-sm 
                   focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light text-sm"
        >
        <button type="submit" 
                class="bg-secondary-blue text-white font-semibold py-2.5 px-5 rounded-lg 
                       hover:bg-primary-dark transition-default shadow-sm text-sm">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
    </form>
    
    <a href="/admin/tagihan/export/<?= $bulan_terpilih ?>" target="_blank" 
       class="bg-error-red hover:bg-error-red/80 text-white font-semibold py-2.5 px-5 rounded-lg 
              shadow-custom transition-default transform hover:scale-[1.02] flex items-center text-sm">
        <i class="fas fa-file-pdf mr-2 text-sm"></i> Cetak Laporan PDF
    </a>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-center w-[5%]">No</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[25%]">Nama Klien</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[15%]">Paket</th> 
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-center w-[10%]">Jml CCTV</th> 
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[20%]">Total Tagihan</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-center w-[15%]">Status</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php $i = 1 + (20 * ($pager->getCurrentPage('tagihan') - 1)); ?>
            <?php foreach ($tagihan as $t): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-4 font-semibold text-center text-sm"><?= $i++ ?></td>
                <td class="py-3 px-4 font-semibold text-gray-900 text-sm"><?= esc($t['nama_klien']) ?></td>
                <td class="py-3 px-4 text-sm text-primary-blue font-medium"><?= esc($t['nama_paket']) ?></td> 
                <td class="py-3 px-4 text-center text-sm"><?= esc($t['jumlah_cctv']) ?></td> 
                
                <td class="py-3 px-4 text-lg font-extrabold text-text-dark">Rp <?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                
                <td class="py-3 px-4 text-center">
                    <?php if($t['status_pembayaran'] == 'lunas'): ?>
                        <span class="bg-success-green/20 text-success-green py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-check-circle mr-1"></i> Lunas
                        </span>
                    <?php else: ?>
                        <span class="bg-error-red/20 text-error-red py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-clock mr-1"></i> Belum Bayar
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($tagihan)): ?>
                <tr>
                    <td colspan="6" class="py-12 text-center text-text-secondary text-lg font-medium bg-background-light rounded-b-xl">
                        Tidak ada tagihan yang ditemukan untuk bulan yang dipilih.
                    </td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>
    
    <div class="mt-8 flex justify-center">
        <?= $pager->links('tagihan', 'default_full') ?>
    </div>
</div>

<?= $this->endSection() ?>