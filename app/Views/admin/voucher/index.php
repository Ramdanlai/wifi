<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Cetak Voucher Tagihan <i class="fas fa-ticket-alt text-secondary-blue ml-1"></i>
        <span class="text-secondary-blue">(Bulan: <?= esc($bulanIni) ?>)</span>
    </h1>
    
    <?php if (!empty($tagihan)): ?>
    <a href="/admin/voucher/generate" 
       class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg 
              shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
        <i class="fas fa-print mr-2 text-sm"></i> Download Semua Voucher (PDF)
    </a>
    <?php endif; ?>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light">
    <?php if (!empty($tagihan)): ?>
    
    <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-900 p-4 rounded-lg shadow-custom-sm mb-6 flex justify-between items-center transition-default">
        <p class="text-lg font-semibold flex items-center">
            <i class="fas fa-exclamation-triangle mr-3 text-2xl"></i> 
            Ditemukan <?= count($tagihan) ?> tagihan yang belum lunas untuk periode ini.
        </p>
        <p class="text-sm text-yellow-800 hidden sm:block">
            Siap dicetak sebagai voucher penagihan.
        </p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-border-light">
            
            <thead class="bg-primary-blue">
                <tr>
                    <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-center w-[5%]">No</th>
                    <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[40%]">Nama Klien</th>
                    <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[25%]">Paket Langganan</th>
                    <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-left w-[30%]">Total Tagihan</th>
                </tr>
            </thead>
            
            <tbody class="divide-y divide-border-light text-text-dark">
                <?php $i = 1; ?>
                <?php foreach ($tagihan as $t): ?>
                <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                    <td class="py-3 px-4 font-semibold text-center text-sm"><?= $i++ ?></td>
                    <td class="py-3 px-4 font-semibold text-gray-900 text-sm"><?= esc($t['nama_klien']) ?></td>
                    <td class="py-3 px-4 text-sm text-primary-blue font-medium"><?= esc($t['nama_paket']) ?></td>
                    <td class="py-3 px-4 text-lg font-extrabold text-text-dark">Rp <?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-6 text-sm text-text-secondary border-t border-border-light pt-4">
        <i class="fas fa-info-circle mr-1 text-secondary-blue"></i> Daftar di atas mencakup semua tagihan yang Belum Lunas pada sistem untuk bulan <?= esc($bulanIni) ?>, yang siap untuk dicetak vouchernya.
    </div>

    <?php else: ?>
    
    <div class="text-center py-12 bg-success-green/10 rounded-lg border border-success-green/30 transition-default">
        <i class="fas fa-check-double text-5xl text-success-green mb-4"></i>
        <p class="text-2xl font-bold text-success-green">Semua Tagihan Sudah Beres!</p>
        <p class="text-text-secondary mt-2">👍 Semua tagihan yang harus dicetak voucher untuk bulan ini (<?= esc($bulanIni) ?>) sudah tercatat **Lunas**. Tidak ada voucher yang perlu dicetak.</p>
    </div>
    
    <?php endif; ?>
</div>
<?= $this->endSection() ?>