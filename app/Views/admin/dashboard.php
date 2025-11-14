<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight border-b-2 border-blue-200 pb-2">
            Panel Kontrol Utama <i class="fas fa-chart-bar text-blue-600 ml-2"></i>
        </h1>
    </div>

    <!-- PERUBAHAN: Form Filter Bulan -->
    <div class="bg-white p-4 rounded-xl shadow-lg mb-6 border border-gray-100">
        <form action="/admin/dashboard" method="GET" class="flex items-center space-x-4">
            <label for="bulan" class="font-bold text-gray-700 text-lg">Tampilkan Data Bulan:</label>
            <input type="month" name="bulan" id="bulan" value="<?= $bulan_terpilih ?>" class="shadow-sm border-gray-300 rounded-lg py-2 px-3 focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-blue-700 transition duration-200 shadow-sm">
                Tampilkan
            </button>
        </form>
    </div>
    
    <!-- PERUBAHAN: Kartu Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-xl shadow-lg transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer border border-green-300/30">
            <div class="flex items-center">
                <div class="bg-green-500 text-white rounded-full p-4 mr-4 shadow-lg shadow-green-500/40">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
                <div>
                    <h2 class="text-sm font-medium text-gray-600 uppercase tracking-wider">Pendapatan (Cash)</h2>
                    <p class="text-4xl font-extrabold mt-1 text-green-600">Rp <?= number_format($totalCash ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer border border-blue-300/30">
            <div class="flex items-center">
                <div class="bg-blue-600 text-white rounded-full p-4 mr-4 shadow-lg shadow-blue-600/40">
                    <i class="fas fa-exchange-alt fa-2x"></i>
                </div>
                <div>
                    <h2 class="text-sm font-medium text-gray-600 uppercase tracking-wider">Pendapatan (Transfer)</h2>
                    <p class="text-4xl font-extrabold mt-1 text-blue-600">Rp <?= number_format($totalTransfer ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer border border-red-300/30">
            <div class="flex items-center">
                <div class="bg-red-500 text-white rounded-full p-4 mr-4 shadow-lg shadow-red-500/40">
                    <i class="fas fa-file-invoice-dollar fa-2x"></i>
                </div>
                <div>
                    <h2 class="text-sm font-medium text-gray-600 uppercase tracking-wider">Total Tunggakan</h2>
                    <p class="text-4xl font-extrabold mt-1 text-red-600">Rp <?= number_format($totalBelumBayar ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Performa (Tidak berubah, tetap 6 bulan terakhir) -->
    <div class="mt-8 bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">
            Performa Keuangan (6 Bulan Terakhir) <i class="fas fa-chart-area text-blue-600 ml-1"></i>
        </h2>
        <div class="h-96 w-full"> 
            <canvas id="pendapatanChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('pendapatanChart').getContext('2d');
            
            const primaryBlue = '#2563EB'; // Tailwind blue-600
            const textSecondary = '#4B5563'; // Tailwind gray-600
            const gridColor = '#E5E7EB'; // Tailwind gray-200

            const labels = <?= json_encode($chartLabels ?? []) ?>;
            const data = <?= json_encode($chartData ?? []) ?>;

            if (labels.length === 0 || data.length === 0) {
                const chartContainer = document.getElementById('pendapatanChart').parentElement;
                chartContainer.innerHTML = '<p class="text-center text-gray-600 p-10 font-medium">Data performa 6 bulan terakhir tidak tersedia atau kosong. 😞</p>';
                return;
            }

            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, primaryBlue + '66'); 
            gradient.addColorStop(1, primaryBlue + '00');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: data,
                        fill: 'start',
                        backgroundColor: gradient,
                        borderColor: primaryBlue,
                        borderWidth: 3,
                        pointBackgroundColor: primaryBlue,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.9)', 
                            titleColor: '#FFFFFF',
                            bodyColor: '#FFFFFF',
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) { label += ': '; }
                                    if (context.parsed.y !== null) {
                                        const value = typeof context.parsed.y === 'number' ? context.parsed.y : parseFloat(context.parsed.y);
                                        label += 'Rp ' + value.toLocaleString('id-ID'); 
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: gridColor,
                                drawBorder: false
                            },
                            ticks: {
                                color: textSecondary,
                                callback: function(value) {
                                    const numValue = typeof value === 'number' ? value : parseFloat(value);
                                    if (!isNaN(numValue)) {
                                        if (numValue >= 1000000) return 'Rp ' + (numValue / 1000000).toFixed(1) + ' Jt';
                                        if (numValue >= 1000) return 'Rp ' + (numValue / 1000).toFixed(0) + ' Rb';
                                        return 'Rp ' + numValue.toLocaleString('id-ID');
                                    }
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: textSecondary }
                        }
                    }
                }
            });
        });
    </script>
<?= $this->endSection() ?>