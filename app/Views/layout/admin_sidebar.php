<div class="p-4 mb-2">
    <div class="text-2xl font-extrabold tracking-wider flex items-center mb-1">
        <i class="fas fa-wifi mr-2 text-secondary-blue text-3xl"></i>
        <span class="text-white">Wifi</span><span class="font-light text-secondary-blue">Pay</span>
    </div>
    <span class="text-xs font-medium text-white opacity-75">Admin Panel</span>
</div>

<nav class="mt-6 space-y-1">
    
    <a href="/admin/dashboard" 
       class="flex items-center py-3 px-4 text-white font-bold bg-secondary-blue shadow-custom border-l-4 border-white transition-default">
        <i class="fas fa-tachometer-alt mr-3 w-5"></i>
        Dashboard
    </a>
    
    <a href="/admin/paket" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-box mr-3 w-5"></i>
        Manajemen Paket
    </a>
    <a href="/admin/klien" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-users mr-3 w-5"></i>
        Data Master Klien
    </a>
    <a href="/admin/tagihan" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-file-invoice-dollar mr-3 w-5"></i>
        Tagihan Bulanan
    </a>
    <a href="/admin/voucher" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-qrcode mr-3 w-5"></i>
        Cetak Voucher
    </a>

    <div x-data="{ open: false }" class="relative pt-2">
        <a @click="open = !open" href="#" 
           class="cursor-pointer w-full flex justify-between items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
            <span class="font-medium flex items-center">
                <i class="fas fa-chart-line mr-3 w-5"></i>
                Laporan
            </span>
            <i class="fas text-sm transition-transform duration-300" 
               :class="{ 'rotate-0': !open, 'rotate-90': open }"></i>
        </a>
        
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="space-y-1 pl-4 mt-1 pb-2 border-l border-primary-dark/80" x-cloak>
            
            <a href="/admin/laporan/pembayaran" 
               class="block py-2 pl-6 pr-4 text-sm text-white opacity-70 hover:opacity-100 hover:text-white hover:bg-primary-dark rounded-r transition-default">
                Pembayaran Klien
            </a>
            <a href="/admin/laporan/petugas" 
               class="block py-2 pl-6 pr-4 text-sm text-white opacity-70 hover:opacity-100 hover:text-white hover:bg-primary-dark rounded-r transition-default">
                Pendapatan Petugas
            </a>
        </div>
    </div>
    
    <div class="border-t border-primary-dark/50 my-4 pt-2"></div>

    <a href="/admin/akun" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-user-cog mr-3 w-5"></i>
        Manajemen Akun
    </a>
    <a href="/admin/log" 
       class="flex items-center py-3 px-4 text-white opacity-85 hover:bg-primary-dark hover:opacity-100 rounded-lg transition-default">
        <i class="fas fa-history mr-3 w-5"></i>
        Log Aktivitas
    </a>
    
    <a href="/logout" 
       class="flex items-center py-3 px-4 mt-4 text-red-300 font-semibold hover:bg-red-700/60 hover:text-white rounded-lg transition-default">
        <i class="fas fa-sign-out-alt mr-3 w-5"></i>
        Logout
    </a>
</nav>