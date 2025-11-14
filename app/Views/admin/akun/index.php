<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex justify-between items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Manajemen Akun Pengguna <i class="fas fa-user-lock text-secondary-blue ml-1"></i>
    </h1>
    <a href="/admin/akun/new" 
       class="bg-primary-blue hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg 
              shadow-custom transition-default transform hover:scale-[1.02] flex items-center">
        <i class="fas fa-user-plus mr-2 text-sm"></i> Tambah Akun Baru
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
<?php if(session()->getFlashdata('error')): ?>
    <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 rounded-lg shadow-custom-sm mb-6 transition-default" role="alert">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle text-error-red text-xl mr-3"></i>
            <span class="font-semibold text-sm"><?= session()->getFlashdata('error') ?></span>
        </div>
    </div>
<?php endif; ?>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-left w-[30%]">Nama Lengkap</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[25%]">Username</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-center w-[15%]">Role</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-center w-[30%]">Aksi</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php foreach ($users as $user): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-4 px-4 font-semibold text-gray-900 flex items-center text-sm">
                    <i class="fas fa-user-circle mr-2 text-text-secondary"></i>
                    <?= esc($user['nama_lengkap']) ?>
                    <?php if ($user['id'] == session()->get('user_id')): ?>
                        <span class="ml-2 bg-secondary-blue/20 text-secondary-blue text-xs font-bold px-2 py-0.5 rounded-full">Anda</span>
                    <?php endif; ?>
                </td>
                <td class="py-4 px-4 text-sm text-text-secondary"><?= esc($user['username']) ?></td>
                
                <td class="py-4 px-4 text-center">
                    <span class="py-1 px-3 rounded-full text-xs font-bold shadow-sm 
                        <?= $user['role'] == 'admin' ? 'bg-error-red/20 text-error-red' : 'bg-success-green/20 text-success-green' ?>">
                        <i class="fas <?= $user['role'] == 'admin' ? 'fa-user-cog' : 'fa-user-tie' ?> mr-1"></i>
                        <?= ucfirst($user['role']) ?>
                    </span>
                </td>
                
                <td class="py-4 px-4 text-center whitespace-nowrap">
                    <a href="/admin/akun/<?= $user['id'] ?>/edit" class="text-secondary-blue hover:text-primary-dark font-medium mr-4 transition-default text-sm">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    
                    <?php if ($user['id'] != session()->get('user_id')): ?>
                    <form action="/admin/akun/<?= $user['id'] ?>" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun <?= esc($user['username']) ?>?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-error-red hover:text-red-800 font-medium transition-default text-sm">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                        </button>
                    </form>
                    <?php else: ?>
                    <span class="text-text-secondary/50 text-sm font-medium">Tidak Dapat Dihapus</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="4" class="py-12 text-center text-text-secondary text-lg font-medium bg-background-light rounded-b-xl">
                        Tidak ada data akun yang ditemukan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>