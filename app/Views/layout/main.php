<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Wifi Pay System Dashboard' ?></title>
    

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= base_url('images/wadaw.png') ?>">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Palet Warna yang Diperbarui
                        'primary-blue': '#1D4ED8',     // Biru Utama
                        'primary-dark': '#1A378D',     // Varian Biru Lebih Gelap
                        'secondary-blue': '#3B82F6',   // Biru Sekunder
                        
                        'background-light': '#F8F9FA', // Latar Belakang Utama yang Sangat Lembut
                        'card-white': '#FFFFFF',       // Putih Murni untuk Kartu/Permukaan
                        
                        'text-dark': '#1F2937',        // Teks Utama
                        'text-secondary': '#6B7280',   // Teks Sekunder/Deskripsi

                        'border-light': '#E5E7EB',     // Garis Batas Halus
                        
                        'error-red': '#EF4444',        
                        'success-green': '#10B981',    
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    boxShadow: {
                        // Shadow diperhalus untuk kesan lebih "premium" dan mendalam
                        'custom-sm': '0 1px 4px rgba(0, 0, 0, 0.04)',
                        'custom': '0 8px 25px rgba(0, 0, 0, 0.08)', // Lebih tebal dan lembut
                        'card-hover': '0 10px 40px rgba(0, 0, 0, 0.15)', 
                        'header-blur': '0 4px 12px rgba(0, 0, 0, 0.06)', // Shadow khusus header
                    },
                    // Animasi Kustom untuk Loading State
                    keyframes: {
                        pulse: {
                            '0%, 100%': { opacity: 1 },
                            '50%': { opacity: .5 },
                        }
                    },
                    animation: {
                        pulse: 'pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        .transition-default {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Custom Scrollbar untuk Sidebar */
        .scrollbar-sidebar {
            scrollbar-width: thin;
            scrollbar-color: #3B82F6 #1D4ED8;
        }
        .scrollbar-sidebar::-webkit-scrollbar {
            width: 8px;
        }
        .scrollbar-sidebar::-webkit-scrollbar-thumb {
            background-color: #3B82F6;
            border-radius: 4px;
        }
        .scrollbar-sidebar::-webkit-scrollbar-track {
            background: #1A378D; 
        }
    </style>
</head>
<body class="bg-background-light font-sans text-text-dark antialiased">
    
    <div x-data="{ sidebarOpen: window.innerWidth >= 1024 }" class="flex min-h-screen">

        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 bg-primary-blue text-white shadow-2xl 
                   transform transition-transform duration-300 ease-in-out 
                   lg:relative lg:translate-x-0 flex flex-col"
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
            @click.away="if(window.innerWidth < 1024) sidebarOpen = false"
        >
            
            <!-- <div class="p-4 flex items-center justify-between border-b border-primary-dark h-16">
                <span class="text-2xl font-extrabold tracking-widest uppercase">WifiPay</span>
                <button @click="sidebarOpen = false" class="text-white opacity-75 hover:opacity-100 focus:outline-none lg:hidden transition-default">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div> -->

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto scrollbar-sidebar">
                 <?= $this->include($sidebar) ?>
            </nav>
            
            <div class="p-4 text-xs text-white opacity-60 border-t border-primary-dark">
                Sistem Versi 2.1 | &copy; 2024
            </div>
            
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            
            <header class="flex justify-between items-center px-6 py-3 bg-card-white border-b border-border-light shadow-header-blur h-16 sticky top-0 z-30">
                
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = true" class="text-primary-blue lg:hidden focus:outline-none p-1 rounded-full hover:bg-gray-100 transition-default">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <h1 class="text-2xl font-extrabold text-text-dark tracking-tight transition-default">
                        <?= $title ?? 'Dashboard Utama' ?>
                    </h1>
                </div>

                <div class="hidden md:block">
                    <div class="relative">
                         <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-text-secondary text-sm"></i>
                        <input type="text" placeholder="Cari data, transaksi, atau menu..." 
                            class="w-72 px-10 py-2 border border-border-light rounded-full text-sm text-text-dark 
                                   focus:border-secondary-blue focus:ring-2 focus:ring-secondary-blue/50 
                                   bg-background-light transition-default focus:bg-card-white shadow-custom-sm">
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="text-text-secondary hover:text-secondary-blue transition-default focus:outline-none relative p-1">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full ring-2 ring-card-white bg-error-red"></span>
                    </button>
                    <div class="w-10 h-10 rounded-full bg-secondary-blue flex items-center justify-center text-base font-semibold text-white 
                                cursor-pointer shadow-custom-sm hover:ring-2 hover:ring-secondary-blue hover:ring-offset-2 hover:ring-offset-background-light transition-default">
                        <i class="fas fa-user-circle text-2xl"></i>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-background-light p-4 sm:p-6">
                <div class="container mx-auto">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
            
            <footer class="p-3 text-center text-xs text-text-secondary border-t border-border-light bg-card-white/70 backdrop-blur-sm">
                &copy; <?= date('Y') ?> Wifi Pay System. 2025.
            </footer>
        </div>

    </div>

    <script>
        // Mempertahankan fungsionalitas Alpine.js untuk sidebar saat resize
        window.addEventListener('resize', () => {
            const sidebarDataElement = document.querySelector('[x-data]');
            if (!sidebarDataElement || !sidebarDataElement.__x) return;
            
            const sidebarData = sidebarDataElement.__x.$data;
            if (window.innerWidth >= 1024 && !sidebarData.sidebarOpen) {
                // Buka sidebar secara default pada desktop (lg)
                sidebarData.sidebarOpen = true;
            }
        });
    </script>
</body>
</html>