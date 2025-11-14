<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Laporan Pendapatan <i class="fas fa-chart-line text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom mb-6 border border-border-light">
    <form action="/petugas/laporan" method="GET" class="flex flex-col space-y-4 sm:flex-row sm:space-y-0 sm:space-x-4 sm:items-end">
        
        <div class="flex-1">
            <label for="start_date" class="font-semibold text-text-dark text-sm block mb-1">
                <i class="fas fa-calendar-day text-secondary-blue mr-1"></i> Dari Tanggal:
            </label>
            <input 
                type="date" 
                name="start_date" 
                id="start_date" 
                value="<?= $startDate ?>" 
                class="border border-border-light rounded-lg py-2.5 px-3 shadow-custom-sm focus:ring-secondary-blue 
                       focus:border-secondary-blue transition-default w-full text-sm bg-background-light"
            >
        </div>
        
        <div class="flex-1">
            <label for="end_date" class="font-semibold text-text-dark text-sm block mb-1">
                <i class="fas fa-calendar-check text-secondary-blue mr-1"></i> Sampai Tanggal:
            </label>
            <input 
                type="date" 
                name="end_date" 
                id="end_date" 
                value="<?= $endDate ?>" 
                class="border border-border-light rounded-lg py-2.5 px-3 shadow-custom-sm focus:ring-secondary-blue 
                       focus:border-secondary-blue transition-default w-full text-sm bg-background-light"
            >
        </div>
        
        <button type="submit" class="bg-primary-blue text-white font-semibold py-2.5 px-5 rounded-lg 
                                     hover:bg-primary-dark transition-default shadow-custom w-full sm:w-auto text-sm">
            <i class="fas fa-filter mr-1 sm:mr-2"></i> Terapkan Filter
        </button>
    </form>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom mb-6 border-t-4 border-success-green transition-default">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-sm font-semibold text-text-secondary uppercase tracking-widest">Total Pendapatan Terkumpul</h2>
            <p class="text-4xl font-extrabold mt-1 text-success-green">
                Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
            </p>
        </div>
        <div class="bg-success-green/20 text-success-green rounded-full p-3 flex-shrink-0 shadow-custom-sm">
            <i class="fas fa-wallet fa-2x"></i>
        </div>
    </div>
    <p class="text-xs text-text-secondary mt-3 border-t border-border-light pt-2">
        Laporan periode: <span class="font-medium"><?= date('d M Y', strtotime($startDate)) ?></span> - <span class="font-medium"><?= date('d M Y', strtotime($endDate)) ?></span>.
    </p>
</div>

<div class="bg-card-white p-4 sm:p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <h2 class="text-xl font-bold text-text-dark mb-4 border-b border-border-light pb-2">Riwayat Transaksi</h2>
    
    <table class="min-w-full divide-y divide-border-light text-sm">
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-3 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-left w-[25%]">Tanggal & Waktu</th>
                <th class="py-3 px-3 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[45%]">Klien</th>
                <th class="py-3 px-3 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-right w-[30%]">Jumlah</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php foreach ($laporan as $row): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-3 whitespace-nowrap text-xs text-text-secondary">
                    <i class="fas fa-calendar-alt mr-1 text-secondary-blue"></i> <?= date('d M Y', strtotime($row['tanggal_bayar'])) ?><br>
                    <span class="text-xs text-text-secondary/80 font-medium ml-4"><?= date('H:i', strtotime($row['tanggal_bayar'])) ?> WIB</span>
                </td>
                <td class="py-3 px-3 font-semibold text-text-dark"><?= esc($row['nama_klien']) ?></td>
                <td class="py-3 px-3 whitespace-nowrap text-base font-extrabold text-success-green text-right">
                    Rp <?= number_format($row['total_tagihan'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="3" class="text-center py-8 text-text-secondary text-base font-medium bg-background-light rounded-b-xl">
                    <i class="fas fa-info-circle mr-2"></i> Tidak ada transaksi yang tercatat untuk periode ini.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>