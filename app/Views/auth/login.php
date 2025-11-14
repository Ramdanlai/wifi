<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Wifi Pay System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= base_url('images/wadaw.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Palet Warna Kustom Premium V3
                        'primary-blue': '#1D4ED8',     // Biru Utama (CTA, Border Aktif)
                        'primary-dark': '#1A378D',     // Varian Biru Lebih Gelap (Hover)
                        'secondary-blue': '#3B82F6',   // Biru Sekunder
                        'background-light': '#F8F9FA', // Latar Belakang Utama
                        'card-white': '#FFFFFF',       // Putih Murni
                        'text-dark': '#1F2937',        // Teks Utama
                        'border-light': '#E5E7EB',     // Garis Batas Halus
                        'error-red': '#EF4444',        // Merah Error
                        'success-green': '#10B981',    // Hijau Success
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    boxShadow: {
                        'custom': '0 8px 25px rgba(0, 0, 0, 0.1)', 
                    }
                }
            }
        }
    </script>
    <style>
        .transition-default {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-background-light font-sans flex items-center justify-center h-screen">
    
    <div class="w-full max-w-sm bg-card-white rounded-xl shadow-custom p-10 border-t-4 border-primary-blue 
                transform transition-default hover:shadow-lg hover:shadow-primary-blue/30">
        
        <div class="text-center mb-8">
            <i class="fas fa-wifi text-5xl text-primary-blue mb-2"></i>
            <h2 class="text-4xl font-extrabold text-text-dark tracking-tight">WIFI PAY</h2>
            <p class="text-text-secondary text-sm mt-1">Sistem Manajemen Pembayaran</p>
        </div>

        <!-- Notifikasi Error (Menggunakan Palet Kustom) -->
        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-error-red/10 border-l-4 border-error-red text-text-dark p-4 rounded-lg shadow-sm mb-6 transition-default" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-xl mr-3 flex-shrink-0 text-error-red"></i>
                    <span class="font-medium text-sm"><?= session()->getFlashdata('error') ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Notifikasi Success (Menggunakan Palet Kustom) -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-success-green/10 border-l-4 border-success-green text-text-dark p-4 rounded-lg shadow-sm mb-6 transition-default" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-xl mr-3 flex-shrink-0 text-success-green"></i>
                    <span class="font-medium text-sm"><?= session()->getFlashdata('success') ?></span>
                </div>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-5">
                <label for="username" class="block text-text-dark text-sm font-semibold mb-2">Username</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-text-secondary"></i>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="w-full pl-12 pr-4 py-3 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        placeholder="Masukkan username Anda"
                        required
                    >
                </div>
            </div>
            
            <div class="mb-8">
                <label for="password" class="block text-text-dark text-sm font-semibold mb-2">Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-text-secondary"></i>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="w-full pl-12 pr-4 py-3 border border-border-light rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:border-secondary-blue transition-default bg-background-light" 
                        placeholder="Masukkan password Anda"
                        required
                    >
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <button type="submit" 
                        class="bg-primary-blue hover:bg-primary-dark text-white font-bold py-3 px-4 rounded-lg 
                               focus:outline-none focus:ring-2 focus:ring-secondary-blue focus:ring-offset-2 w-full 
                               transition-default transform hover:scale-[1.01] shadow-lg shadow-primary-blue/40">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Panel
                </button>
            </div>
        </form>
        
        <p class="text-center text-text-secondary text-xs mt-6">
            &copy; <?= date('Y') ?> Wifi Pay System.
        </p>

    </div>
</body>
</html>