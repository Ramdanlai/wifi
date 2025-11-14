<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Daftar Manajemen Paket <i class="fas fa-box-open text-secondary-blue ml-1"></i>
    </h1>
    <a href="/admin/paket/new" 
       class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-2.5 px-5 rounded-lg 
              shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
        <i class="fas fa-plus mr-2 text-sm"></i> Tambah Paket Baru
    </a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <div class="bg-success-green/10 border-l-4 border-success-green text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-success-green text-xl mr-3"></i>
            <span class="font-semibold text-sm"><?= session()->getFlashdata('success') ?></span>
        </div>
    </div>
<?php endif; ?>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="w-1/12 py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-center">No</th>
                <th class="w-4/12 py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left">Nama Paket</th>
                <th class="w-2/12 py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left">Kecepatan</th>
                <th class="w-2/12 py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left">Harga</th>
                <th class="w-3/12 py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-center">Aksi</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php $i = 1 + (10 * ($pager->getCurrentPage('paket') - 1)); ?>
            <?php foreach ($paket as $p): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-4 font-semibold text-center text-sm"><?= $i++ ?></td>
                <td class="py-3 px-4 font-semibold text-gray-900"><?= esc($p['nama_paket']) ?></td>
                <td class="py-3 px-4 text-sm text-primary-blue font-medium"><?= esc($p['kecepatan']) ?></td>
                <td class="py-3 px-4 text-sm text-success-green font-bold">Rp <?= number_format($p['harga_paket'], 0, ',', '.') ?></td>
                
                <td class="py-3 px-4 text-center whitespace-nowrap">
                    <a href="/admin/paket/<?= $p['id'] ?>/edit" class="text-secondary-blue hover:text-primary-dark font-medium mr-4 transition-default text-sm">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    
                    <form action="/admin/paket/<?= $p['id'] ?>" method="POST" class="inline-block" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket <?= esc($p['nama_paket']) ?>? Tindakan ini tidak dapat dibatalkan.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-error-red hover:text-red-800 font-medium transition-default text-sm">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($paket)): ?>
                <tr>
                    <td colspan="5" class="py-12 text-center text-text-secondary text-lg font-medium bg-background-light rounded-b-xl">
                        Belum ada data paket yang terdaftar. Silakan tambahkan paket baru!
                    </td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>
    
    <div class="mt-8 flex justify-center">
        <?= $pager->links('paket', 'default_full') ?>
    </div>
</div>

<?= $this->endSection() ?>