<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="flex items-center mb-6 border-b border-border-light pb-3">
    <h1 class="text-3xl font-extrabold text-text-dark tracking-tight">
        Log Aktivitas Admin <i class="fas fa-history text-secondary-blue ml-1"></i>
    </h1>
</div>

<div class="bg-card-white p-6 rounded-xl shadow-custom border border-border-light overflow-x-auto">
    <table class="min-w-full divide-y divide-border-light">
        
        <thead class="bg-primary-blue">
            <tr>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tl-xl text-left w-[15%]">Waktu</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[15%]">Username</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider text-left w-[10%]">Aksi</th>
                <th class="py-3 px-4 uppercase font-extrabold text-xs text-white tracking-wider rounded-tr-xl text-left w-[60%]">Deskripsi</th>
            </tr>
        </thead>
        
        <tbody class="divide-y divide-border-light text-text-dark">
            <?php foreach ($logs as $log): ?>
            <tr class="even:bg-background-light hover:bg-secondary-blue/10 transition-default">
                <td class="py-3 px-4 whitespace-nowrap text-sm font-medium"><?= date('d M Y, H:i:s', strtotime($log['created_at'])) ?></td>
                <td class="py-3 px-4 text-sm font-semibold text-text-dark"><?= esc($log['username']) ?></td>
                <td class="py-3 px-4">
                    <?php
                        $colorClass = 'bg-gray-200 text-gray-800';
                        if ($log['action'] == 'CREATE') $colorClass = 'bg-success-green/20 text-success-green';
                        if ($log['action'] == 'UPDATE') $colorClass = 'bg-secondary-blue/20 text-secondary-blue';
                        if ($log['action'] == 'DELETE') $colorClass = 'bg-error-red/20 text-error-red';
                        if ($log['action'] == 'LOGIN') $colorClass = 'bg-primary-dark/20 text-primary-dark';
                    ?>
                    <span class="py-1 px-3 rounded-full text-xs font-bold <?= $colorClass ?>">
                        <?= esc($log['action']) ?>
                    </span>
                </td>
                <td class="py-3 px-4 text-sm text-text-secondary"><?= esc($log['description']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="mt-6 flex justify-center">
        <?= $pager->links('logs', 'default_full') ?>
    </div>
</div>
<?= $this->endSection() ?>