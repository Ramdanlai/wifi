<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Laporan Pendapatan Petugas <i class="fas fa-money-bill-wave text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom mb-6 flex flex-col md:flex-row justify-between items-center border border-border-light">
    <form action="/admin/laporan/petugas" method="GET" class="flex flex-wrap items-center space-y-4 md:space-y-0 md:space-x-6 w-full">
        
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <label for="start_date" class="font-semibold text-text-dark text-sm flex-shrink-0">
                <i class="fas fa-calendar-day text-secondary-blue mr-1"></i> Dari Tanggal:
            </label>
            <input 
                type="date" 
                name="start_date" 
                id="start_date" 
                value="<?= $startDate ?>" 
                class="border border-border-light rounded-lg py-2.5 px-4 shadow-custom-sm 
                       focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light text-sm w-full"
            >
        </div>
        
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <label for="end_date" class="font-semibold text-text-dark text-sm flex-shrink-0">
                <i class="fas fa-calendar-check text-secondary-blue mr-1"></i> Sampai Tanggal:
            </label>
            <input 
                type="date" 
                name="end_date" 
                id="end_date" 
                value="<?= $endDate ?>" 
                class="border border-border-light rounded-lg py-2.5 px-4 shadow-custom-sm 
                       focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light text-sm w-full"
            >
        </div>
        
        <button type="submit" class="bg-primary-blue text-white font-semibold py-2.5 px-6 rounded-lg 
                                     hover:bg-primary-dark transition-default shadow-custom transform hover:scale-[1.01] text-sm w-full md:w-auto">
            <i class="fas fa-filter mr-2"></i> Terapkan Filter
        </button>
    </form>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <p class="text-sm font-semibold text-text-dark mb-6">
        Rincian pendapatan untuk periode: 
        <span class="text-secondary-blue"><?= date('d M Y', strtotime($startDate)) ?></span> s/d 
        <span class="text-secondary-blue"><?= date('d M Y', strtotime($endDate)) ?></span>
    </p>

    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-center w-[5%]">No</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[45%]">Nama Petugas</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-center w-[25%]">Jumlah Transaksi</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-left w-[25%]">Total Pendapatan</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php $i = 1; $grandTotal = 0; ?>
            <?php foreach ($laporan as $row): ?>
            <?php $grandTotal += $row['total_pendapatan']; ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-4 font-semibold text-center text-sm"><?= $i++ ?></td>
                <td class="py-3 px-4 font-medium text-gray-900 flex items-center text-sm">
                    <i class="fas fa-user-circle mr-2 text-secondary-blue"></i>
                    <?= esc($row['nama_lengkap']) ?>
                </td>
                <td class="py-3 px-4 text-center text-base font-bold text-text-dark"><?= esc($row['jumlah_transaksi']) ?></td>
                <td class="py-3 px-4 text-xl font-extrabold text-success-green">Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="4" class="py-12 text-center text-text-secondary text-lg font-medium bg-background-light rounded-b-xl">
                        Tidak ada data pendapatan yang tercatat untuk periode ini.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        
        <?php if (!empty($laporan)): ?>
        <tfoot>
            <tr class="bg-background-light border-t-4 border-primary-blue/30">
                <td colspan="3" class="py-4 px-4 text-right text-xl font-extrabold text-text-dark uppercase">Grand Total Pendapatan:</td>
                <td class="py-4 px-4 text-2xl font-extrabold text-success-green">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</div>
<?= $this->endSection() ?>