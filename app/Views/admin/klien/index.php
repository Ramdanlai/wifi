<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Data Master Klien <i class="fas fa-users-cog text-secondary-blue ml-1"></i>
    </h1>
    <div class="flex space-x-3">
        <a href="/admin/klien/import" 
           class="bg-success-green hover:bg-success-green/80 text-white font-semibold py-2.5 px-5 rounded-lg 
                  shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
            <i class="fas fa-file-excel mr-2 text-sm"></i> Import Excel
        </a>
        <a href="/admin/klien/new" 
           class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-2.5 px-5 rounded-lg 
                  shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
            <i class="fas fa-user-plus mr-2 text-sm"></i> Tambah Klien
        </a>
    </div>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="bg-success-green/10 border-l-4 border-success-green text-text-dark p-4 mb-6 rounded-lg shadow-custom-sm transition-default" role="alert">
        <div class="flex items-center">
             <i class="fas fa-check-circle text-success-green text-xl mr-3"></i>
            <p class="font-semibold text-sm">Sukses! <?= session()->getFlashdata('success') ?></p>
        </div>
    </div>
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
    <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 mb-6 rounded-lg shadow-custom-sm transition-default" role="alert">
        <div class="flex items-center">
             <i class="fas fa-times-circle text-error-red text-xl mr-3"></i>
            <p class="font-semibold text-sm">Error! <?= session()->getFlashdata('error') ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="bg-card-white p-6 rounded-xl shadow-custom mb-6 border border-border-light">
    <form action="/admin/klien" method="GET" class="flex flex-wrap items-center space-y-3 md:space-y-0 md:space-x-6">
        <label for="status" class="font-semibold text-text-dark text-sm flex-shrink-0">
            <i class="fas fa-filter text-secondary-blue mr-1"></i> Filter Status:
        </label>
        
        <select name="status" id="status" 
                class="w-full md:w-48 border border-border-light rounded-lg py-2.5 px-4 shadow-custom-sm 
                       focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light text-sm">
            <option value="">Semua Klien</option>
            <option value="aktif" <?= ($statusFilter == 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= ($statusFilter == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
        </select>
        
        <button type="submit" 
                class="bg-secondary-blue text-white font-semibold py-2.5 px-5 rounded-lg 
                       hover:bg-primary-dark transition-default shadow-sm text-sm">
            Terapkan Filter
        </button>
        
        <a href="/admin/klien" 
           class="text-text-secondary hover:text-text-dark font-medium py-2 px-3 rounded-lg hover:bg-background-light transition-default text-sm">
            <i class="fas fa-sync-alt mr-1"></i> Reset
        </a>
    </form>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-left w-[18%]">Nama Klien</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[25%]">Alamat/LOS</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[15%]">Paket</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[15%]">Tgl Aktif</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-center w-[15%]">Status</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-center w-[12%]">Aksi</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php foreach ($klien as $k): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-4 font-semibold text-gray-900 text-sm"><?= esc($k['nama_klien']) ?></td>
                <td class="py-3 px-4 text-xs text-text-secondary"><?= esc($k['alamat_los']) ?></td>
                <td class="py-3 px-4 text-sm text-primary-blue font-medium"><?= esc($k['nama_paket']) ?></td>
                <td class="py-3 px-4 text-sm font-medium text-text-dark"><?= date('d M Y', strtotime($k['tanggal_aktif'])) ?></td>
                
                <td class="py-3 px-4 text-center">
                    <?php if($k['status_berlangganan'] == 'aktif'): ?>
                        <span class="bg-success-green/20 text-success-green py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-check-circle mr-1"></i> Aktif
                        </span>
                    <?php else: ?>
                        <span class="bg-error-red/20 text-error-red py-1 px-3 rounded-full text-xs font-bold">
                            <i class="fas fa-times-circle mr-1"></i> Nonaktif
                        </span>
                    <?php endif; ?>
                </td>
                
                <td class="py-3 px-4 text-center whitespace-nowrap">
                    <a href="/admin/klien/<?= $k['id'] ?>/edit" class="text-secondary-blue hover:text-primary-dark transition-default text-base p-1" title="Edit Klien">
                        <i class="fas fa-edit"></i>
                    </a>
                    
                    <form action="/admin/klien/<?= $k['id'] ?>" method="POST" class="inline-block ml-3" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus klien <?= esc($k['nama_klien']) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-error-red hover:text-red-800 transition-default text-base p-1" title="Hapus Klien">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($klien)): ?>
                <tr>
                    <td colspan="6" class="py-12 text-center text-text-secondary text-lg font-medium bg-background-light rounded-b-xl">
                        Tidak ada data klien yang ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="mt-8 flex justify-center">
        <?= $pager->links('klien', 'default_full') ?>
    </div>
</div>
<?= $this->endSection() ?>