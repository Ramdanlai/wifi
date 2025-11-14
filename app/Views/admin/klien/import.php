<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Import Data Klien Massal <i class="fas fa-file-import text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-8 rounded-xl shadow-custom border border-border-light max-w-3xl mx-auto">
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-error-red text-xl mr-3"></i>
                <span class="font-semibold text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
        </div>
    <?php endif; ?>

    <div class="mb-8 p-6 bg-secondary-blue/10 border-l-4 border-secondary-blue text-text-dark rounded-lg shadow-custom-sm">
        <h4 class="font-extrabold text-xl text-primary-blue mb-3 flex items-center">
            <i class="fas fa-lightbulb mr-3"></i> Petunjuk Import Data Penting
        </h4>
        <ol class="list-decimal list-inside space-y-2 text-sm">
            <li>Langkah pertama adalah **Unduh template Excel** yang sudah disediakan di bawah.</li>
            <li>Isi data klien pada template. **PENTING:** Untuk kolom **`paket_id`**, gunakan **ID numerik** yang benar dari paket yang terdaftar di sistem.</li>
            <li>Setelah selesai, simpan file Anda (format `.xls` atau `.xlsx`), lalu unggah.</li>
        </ol>
    </div>

    <div class="mb-8 border-b pb-6 border-border-light">
        <h2 class="text-lg font-bold text-text-dark mb-3">1. Unduh Template Data Klien</h2>
        <a href="/admin/klien/download-template" 
           class="bg-success-green hover:bg-success-green/80 text-white font-semibold py-3 px-6 rounded-lg 
                  shadow-custom transition-default transform hover:scale-[1.02] flex items-center w-max">
            <i class="fas fa-file-excel mr-2 text-lg"></i> Download Template Excel
        </a>
    </div>

    <form action="/admin/klien/process-import" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <h2 class="text-lg font-bold text-text-dark mb-3">2. Unggah File Data yang Sudah Diisi</h2>
        <div class="mb-6">
            <label for="excel_file" class="block text-text-dark text-sm font-semibold mb-2">Pilih File Excel (.xls, .xlsx)</label>
            <input 
                type="file" 
                name="excel_file" 
                id="excel_file" 
                class="w-full border border-border-light rounded-lg py-2.5 px-3 text-text-dark bg-background-light 
                       focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default" 
                required
                accept=".xls, .xlsx"
            >
        </div>
        
        <div class="flex items-center justify-between mt-8 pt-6 border-t border-border-light">
            <a href="/admin/klien" class="text-text-secondary hover:text-text-dark font-medium py-2 px-4 rounded transition-default">
                <i class="fas fa-arrow-left mr-2"></i> Batal & Kembali
            </a>
            
            <button type="submit" 
                    class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg 
                           shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
                <i class="fas fa-cloud-upload-alt mr-2"></i> Unggah & Proses Data
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>