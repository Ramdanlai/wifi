<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-gray-100 pb-3">
    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
        Laporan Pembayaran Klien <i class="fas fa-file-invoice-dollar text-blue-600 ml-1"></i>
    </h1>
</div>

<!-- Filter Bulan -->
<div class="bg-white p-6 rounded-xl shadow-lg mb-6 flex flex-col md:flex-row justify-between items-center border border-gray-100">
    <form action="/admin/laporan/pembayaran" method="GET" class="flex items-center space-x-4 mb-4 md:mb-0">
        <label for="bulan" class="font-semibold text-gray-700 text-sm flex-shrink-0">
            <i class="fas fa-calendar-alt text-blue-600 mr-1"></i> Tampilkan Bulan:
        </label>
        <input 
            type="month" 
            name="bulan" 
            id="bulan" 
            value="<?= $bulan_terpilih ?>" 
            class="border border-gray-200 rounded-lg py-2.5 px-4 shadow-sm 
                   focus:ring-blue-500 focus:border-blue-500 transition duration-150 bg-gray-50 text-sm"
        >
        <button type="submit" 
                class="bg-blue-600 text-white font-semibold py-2.5 px-5 rounded-lg 
                       hover:bg-blue-700 transition duration-150 shadow-sm text-sm">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
    </form>
</div>

<!-- PERUBAHAN RINGKASAN: 3 KARTU -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500 transition duration-150">
        <div class="flex items-center">
            <div class="bg-green-100 text-green-600 rounded-full p-3 mr-4">
                <i class="fas fa-money-bill-wave fa-2x"></i>
            </div>
            <div>
                <h2 class="text-sm font-medium text-gray-600 uppercase tracking-widest">Total Pemasukan (Cash)</h2>
                <p class="text-4xl font-extrabold mt-1 text-green-600">Rp <?= number_format($pendapatanCash, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500 transition duration-150">
        <div class="flex items-center">
            <div class="bg-blue-100 text-blue-600 rounded-full p-3 mr-4">
                <i class="fas fa-exchange-alt fa-2x"></i>
            </div>
            <div>
                <h2 class="text-sm font-medium text-gray-600 uppercase tracking-widest">Total Pemasukan (Transfer)</h2>
                <p class="text-4xl font-extrabold mt-1 text-blue-600">Rp <?= number_format($pendapatanTransfer, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-500 transition duration-150">
        <div class="flex items-center">
            <div class="bg-red-100 text-red-600 rounded-full p-3 mr-4">
                <i class="fas fa-file-invoice fa-2x"></i>
            </div>
            <div>
                <h2 class="text-sm font-medium text-gray-600 uppercase tracking-widest">Total Tunggakan</h2>
                <p class="text-4xl font-extrabold mt-1 text-red-600">Rp <?= number_format($tunggakan, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail -->
<div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        
        <thead class="bg-blue-600">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-center w-[5%]">No</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[35%]">Nama Klien</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[25%]">Paket</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[20%]">Total Tagihan</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-center w-[15%]">Status</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-gray-100 text-gray-800">
            <?php $i = 1; // Pager dinonaktifkan di controller, jadi kita mulai dari 1 ?>
            <?php foreach ($tagihan as $t): ?>
            <tr class="even:bg-gray-50 hover:bg-blue-50 transition duration-150">
                <td class="py-3 px-4 font-semibold text-center text-sm"><?= $i++ ?></td>
                <td class="py-3 px-4 font-semibold text-gray-900 text-sm"><?= esc($t['nama_klien']) ?></td>
                <td class="py-3 px-4 text-sm text-blue-700 font-medium"><?= esc($t['nama_paket']) ?></td>
                <td class="py-3 px-4 text-lg font-bold text-gray-900">Rp <?= number_format($t['total_tagihan'], 0, ',', '.') ?></td>
                
                <td class="py-3 px-4 text-center">
                    <!-- PERUBAHAN LOGIKA STATUS PEMBAYARAN -->
                    <?php if($t['status_pembayaran'] == 'cash'): ?>
                        <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-check-circle mr-1"></i> Cash
                        </span>
                    <?php elseif($t['status_pembayaran'] == 'transfer'): ?>
                        <span class="bg-blue-100 text-blue-700 py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-check-circle mr-1"></i> Transfer
                        </span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-times-circle mr-1"></i> Belum Bayar
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($tagihan)): ?>
                <tr>
                    <td colspan="5" class="py-12 text-center text-gray-500 text-lg font-medium bg-gray-50 rounded-b-xl">
                        Tidak ada data tagihan yang ditemukan untuk periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        </table>
</div>
<?= $this->endSection() ?>