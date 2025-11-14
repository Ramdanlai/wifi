<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Edit Akun: 
        <span class="text-secondary-blue"><?= esc($user['nama_lengkap']) ?></span> 
        <i class="fas fa-user-edit text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-8 rounded-xl shadow-custom border border-border-light max-w-lg mx-auto">
    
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

    <form action="/admin/akun/<?= $user['id'] ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        
        <div class="mb-5">
            <label for="nama_lengkap" class="block text-text-dark text-sm font-semibold mb-2">Nama Lengkap</label>
            <input 
                type="text" 
                name="nama_lengkap" 
                id="nama_lengkap" 
                class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                value="<?= old('nama_lengkap', $user['nama_lengkap']) ?>" 
                required
            >
        </div>
        
        <div class="mb-5">
            <label for="username" class="block text-text-dark text-sm font-semibold mb-2">Username</label>
            <input 
                type="text" 
                name="username" 
                id="username" 
                class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                value="<?= old('username', $user['username']) ?>" 
                required
            >
        </div>
        
        <div class="mb-5">
            <label for="password" class="block text-text-dark text-sm font-semibold mb-2">Password Baru</label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
                placeholder="Masukkan password baru (kosongkan jika tidak diubah)"
            >
            <p class="text-text-secondary text-xs italic mt-2 flex items-center">
                <i class="fas fa-info-circle mr-1 text-secondary-blue"></i> Kosongkan kolom ini jika Anda tidak ingin mengubah password.
            </p>
        </div>
        
        <div class="mb-8">
            <label for="role" class="block text-text-dark text-sm font-semibold mb-2">Role Akses</label>
            <select 
                name="role" 
                id="role" 
                class="w-full px-4 py-2.5 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light"
            >
                <option value="petugas" class="text-success-green" <?= old('role', $user['role']) == 'petugas' ? 'selected' : '' ?>>👤 Petugas</option>
                <option value="admin" class="text-error-red" <?= old('role', $user['role']) == 'admin' ? 'selected' : '' ?>>👑 Admin</option>
            </select>
        </div>
        
        <div class="flex items-center justify-between pt-6 border-t border-border-light">
            <a href="/admin/akun" class="text-text-secondary hover:text-text-dark font-medium py-2 px-4 rounded transition-default">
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