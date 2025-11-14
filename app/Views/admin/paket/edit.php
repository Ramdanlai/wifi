<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Edit Paket: 
        <span class="text-secondary-blue"><?= esc($paket['nama_paket']) ?></span> 
        <i class="fas fa-tools text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-8 rounded-xl shadow-custom border border-border-light max-w-3xl mx-auto">
    
    <?php if(session()->get('errors')): ?>
        <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-error-red text-xl mr-3"></i>
                <strong class="font-bold text-sm">Kesalahan Validasi:</strong>
            </div>
            <ul class="mt-3 ml-2 list-disc list-inside text-sm">
                <?php foreach (session()->get('errors') as $error) : ?>
                    <li class="text-error-red"><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/paket/<?= $paket['id'] ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="mb-4">
                <label for="nama_paket" class="block text-text-dark text-sm font-semibold mb-2">Nama Paket</label>
                <input 
                    type="text" 
                    name="nama_paket" 
                    id="nama_paket" 
                    class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                    value="<?= old('nama_paket', $paket['nama_paket']) ?>"
                    placeholder="Misalnya: Paket Keluarga Super Cepat"
                >
            </div>
            
            <div class="mb-4">
                <label for="kecepatan" class="block text-text-dark text-sm font-semibold mb-2">Kecepatan <span class="text-xs text-text-secondary">(Contoh: 10 Mbps)</span></label>
                <input 
                    type="text" 
                    name="kecepatan" 
                    id="kecepatan" 
                    class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                    value="<?= old('kecepatan', $paket['kecepatan']) ?>"
                    placeholder="Masukkan kecepatan, cth: 20 Mbps"
                >
            </div>
            
            <div class="mb-4">
                <label for="harga_paket" class="block text-text-dark text-sm font-semibold mb-2">Harga Paket (Rp)</label>
                <input 
                    type="number" 
                    name="harga_paket" 
                    id="harga_paket" 
                    class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                    value="<?= old('harga_paket', $paket['harga_paket']) ?>"
                    placeholder="Masukkan harga tanpa titik/koma, cth: 150000"
                >
            </div>
            
            <div class="mb-4">
                <label for="harga_per_cctv" class="block text-text-dark text-sm font-semibold mb-2">Harga per CCTV <span class="text-xs text-text-secondary">(Opsional, Rp)</span></label>
                <input 
                    type="number" 
                    name="harga_per_cctv" 
                    id="harga_per_cctv" 
                    class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                    value="<?= old('harga_per_cctv', $paket['harga_per_cctv']) ?>"
                    placeholder="Kosongkan jika tidak berlaku, cth: 50000"
                >
            </div>
        </div>
        
        <div class="flex items-center justify-between pt-6 mt-4 border-t border-border-light">
            <a href="/admin/paket" class="text-text-secondary hover:text-text-dark font-medium py-2 px-4 rounded transition-default">
                <i class="fas fa-arrow-left mr-2"></i> Batal & Kembali
            </a>
            
            <button type="submit" 
                    class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg 
                           shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>