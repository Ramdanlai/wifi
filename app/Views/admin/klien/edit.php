<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Edit Klien: 
        <span class="text-secondary-blue"><?= esc($klien['nama_klien']) ?></span> 
        <i class="fas fa-edit text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-8 rounded-xl shadow-custom border border-border-light max-w-4xl mx-auto">
    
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

    <form action="/admin/klien/<?= $klien['id'] ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-10 gap-y-6">
            
            <div>
                <h2 class="text-xl font-bold text-text-dark mb-4 pb-2 border-b border-border-light">
                    <i class="fas fa-address-card text-secondary-blue mr-2 text-base"></i> Informasi Dasar & Kontak
                </h2>

                <div class="mb-5">
                    <label for="nama_klien" class="block text-text-dark text-sm font-semibold mb-2">Nama Klien</label>
                    <input 
                        type="text" 
                        name="nama_klien" 
                        id="nama_klien"
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        value="<?= old('nama_klien', $klien['nama_klien']) ?>"
                        placeholder="Nama lengkap klien"
                        required
                    >
                </div>
                
                <div class="mb-5">
                    <label for="alamat_los" class="block text-text-dark text-sm font-semibold mb-2">Alamat / LOS</label>
                    <textarea 
                        name="alamat_los" 
                        id="alamat_los"
                        rows="3" 
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
                        placeholder="Alamat pemasangan atau keterangan LOS"
                        required
                    ><?= old('alamat_los', $klien['alamat_los']) ?></textarea>
                </div>
                
                <div class="mb-5">
                    <label for="no_whatsapp" class="block text-text-dark text-sm font-semibold mb-2">No. WhatsApp</label>
                    <input 
                        type="text" 
                        name="no_whatsapp" 
                        id="no_whatsapp"
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        value="<?= old('no_whatsapp', $klien['no_whatsapp']) ?>"
                        placeholder="Nomor telepon yang terhubung WhatsApp"
                    >
                </div>

                <div class="mb-5">
                    <label for="keterangan" class="block text-text-dark text-sm font-semibold mb-2">Keterangan Tambahan</label>
                    <textarea 
                        name="keterangan" 
                        id="keterangan"
                        rows="3" 
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
                        placeholder="Catatan khusus mengenai instalasi atau klien"
                    ><?= old('keterangan', $klien['keterangan']) ?></textarea>
                </div>
            </div>
            
            <div>
                <h2 class="text-xl font-bold text-text-dark mb-4 pb-2 border-b border-border-light">
                    <i class="fas fa-wifi text-secondary-blue mr-2 text-base"></i> Rincian Layanan & Status
                </h2>

                <div class="mb-5">
                    <label for="paket_id" class="block text-text-dark text-sm font-semibold mb-2">Paket Langganan</label>
                    <select 
                        name="paket_id" 
                        id="paket_id"
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
                        required
                    >
                        <option value="">-- Pilih Paket --</option>
                        <?php foreach($pakets as $paket): ?>
                            <option value="<?= $paket['id'] ?>" <?= old('paket_id', $klien['paket_id']) == $paket['id'] ? 'selected' : '' ?>>
                                <?= esc($paket['nama_paket']) ?> (<?= esc($paket['kecepatan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block text-text-dark text-sm font-semibold mb-2">Jumlah CCTV</label>
                    <input 
                        type="number" 
                        name="jumlah_cctv" 
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        value="<?= old('jumlah_cctv', $klien['jumlah_cctv']) ?>"
                        placeholder="Masukkan jumlah unit CCTV"
                    >
                </div>
                
                <div class="mb-5">
                    <label class="block text-text-dark text-sm font-semibold mb-2">Tanggal Aktif (Pasang)</label>
                    <input 
                        type="date" 
                        name="tanggal_aktif" 
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        value="<?= old('tanggal_aktif', $klien['tanggal_aktif']) ?>"
                    >
                </div>
                
                <div class="mb-5">
                    <label for="status_berlangganan" class="block text-text-dark text-sm font-semibold mb-2">Status Berlangganan</label>
                    <select 
                        name="status_berlangganan" 
                        id="status_berlangganan"
                        class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
                    >
                        <option value="aktif" class="text-success-green" <?= old('status_berlangganan', $klien['status_berlangganan']) == 'aktif' ? 'selected' : '' ?>>✅ Aktif</option>
                        <option value="nonaktif" class="text-error-red" <?= old('status_berlangganan', $klien['status_berlangganan']) == 'nonaktif' ? 'selected' : '' ?>>❌ Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-between mt-8 pt-6 border-t border-border-light">
            <a href="/admin/klien" class="text-text-secondary hover:text-text-dark font-medium py-2 px-4 rounded transition-default">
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