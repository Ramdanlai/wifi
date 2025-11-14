<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Library untuk scan QR Code -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<h1 class="text-3xl font-bold text-gray-800 mb-6">Scan QR Code Voucher</h1>

<div class="bg-white p-6 rounded-lg shadow-md max-w-lg mx-auto">
    <!-- Area untuk menampilkan kamera -->
    <div id="reader" class="w-full h-auto border-2 border-dashed rounded-lg overflow-hidden"></div>
    
    <!-- Tombol Ganti Kamera -->
    <div class="mt-4 text-center">
        <button id="changeCameraButton" class="bg-gray-700 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-800 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center mx-auto" disabled>
            <i class="fas fa-sync-alt mr-2"></i> Ganti Kamera
        </button>
        <p id="cameraCountMessage" class="text-xs text-gray-500 mt-2"></p>
    </div>
    
    <!-- Area untuk menampilkan pesan status -->
    <div id="status-message" class="mt-4 text-center font-semibold"></div>
</div>

<!-- Modal Konfirmasi Pembayaran (awalnya tersembunyi) -->
<div id="konfirmasiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                <i class="fas fa-money-check-alt text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Konfirmasi Pembayaran</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-700" id="modal-content">
                    Memuat data...
                </p>
            </div>
            <!-- Tombol Pembayaran Baru -->
            <div class="items-center px-4 py-3 gap-3 flex flex-col sm:flex-row-reverse">
                <button id="batalButton" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md w-full sm:w-auto hover:bg-gray-300">
                    Batal
                </button>
                <button id="transferButton" class="px-4 py-2 bg-blue-500 text-white rounded-md w-full sm:w-auto hover:bg-blue-600">
                    <i class="fas fa-exchange-alt mr-1"></i> Bayar (Transfer)
                </button>
                <button id="cashButton" class="px-4 py-2 bg-green-500 text-white rounded-md w-full sm:w-auto hover:bg-green-600">
                    <i class="fas fa-money-bill-wave mr-1"></i> Bayar (Cash)
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const statusMessage = document.getElementById('status-message');
        const konfirmasiModal = document.getElementById('konfirmasiModal');
        const modalContent = document.getElementById('modal-content');
        const batalButton = document.getElementById('batalButton');
        const cashButton = document.getElementById('cashButton');
        const transferButton = document.getElementById('transferButton');
        const changeCameraButton = document.getElementById('changeCameraButton');
        const cameraCountMessage = document.getElementById('cameraCountMessage');

        let currentTagihanId = null;
        let html5QrCode;
        let currentFacingMode = "environment"; // Mulai dengan kamera belakang
        let cameraDevices = [];

        // Inisialisasi scanner
        html5QrCode = new Html5Qrcode("reader");

        // Fungsi untuk memulai pemindaian
        const startScanner = (facingMode) => {
            html5QrCode.start(
                { facingMode: facingMode },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                onScanSuccess,
                (errorMessage) => { /* Abaikan error */ }
            ).catch((err) => {
                statusMessage.innerHTML = `<span class="text-red-500">Gagal memulai kamera. Pastikan Anda memberikan izin.</span>`;
            });
        }

        // Cek jumlah kamera
        Html5Qrcode.getCameras().then(devices => {
            if (devices && devices.length) {
                cameraDevices = devices;
                cameraCountMessage.innerText = `Ditemukan ${devices.length} kamera.`;
                if (devices.length > 1) {
                    changeCameraButton.disabled = false; // Aktifkan tombol jika ada > 1 kamera
                }
            }
        }).catch(err => {
             cameraCountMessage.innerText = `Tidak bisa mengakses kamera: ${err}`;
        });

        // Event listener untuk ganti kamera
        changeCameraButton.addEventListener('click', () => {
            html5QrCode.stop().then(() => {
                currentFacingMode = (currentFacingMode === "environment") ? "user" : "environment";
                startScanner(currentFacingMode);
            }).catch((err) => {
                 statusMessage.innerHTML = `<span class="text-red-500">Gagal ganti kamera.</span>`;
            });
        });

        // Mulai scanner saat halaman dimuat
        startScanner(currentFacingMode);

        function onScanSuccess(decodedText, decodedResult) {
            html5QrCode.pause();
            statusMessage.innerHTML = `<span class="text-blue-500">QR Code terdeteksi. Meminta detail tagihan...</span>`;
            
            fetch(`/petugas/scanner/detail/${decodedText}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        currentTagihanId = data.data.id;
                        const tagihan = data.data;
                        const totalFormatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(tagihan.total_tagihan);
                        
                        modalContent.innerHTML = `Tagihan untuk <strong>${tagihan.nama_klien}</strong> sebesar <strong>${totalFormatted}</strong>.<br><br>Pilih metode pembayaran:`;
                        konfirmasiModal.classList.remove('hidden');
                    } else {
                        statusMessage.innerHTML = `<span class="text-red-500">Error: ${data.message}</span>`;
                        setTimeout(() => html5QrCode.resume(), 2000);
                    }
                })
                .catch(error => {
                    statusMessage.innerHTML = `<span class="text-red-500">Gagal terhubung ke server. Periksa konsol (F12) untuk detail.</span>`;
                    console.error('Fetch Error:', error);
                    setTimeout(() => html5QrCode.resume(), 2000);
                });
        }

        function resumeScanning() {
            konfirmasiModal.classList.add('hidden');
            statusMessage.innerHTML = 'Arahkan kamera ke QR Code...';
            html5QrCode.resume();
        }

        batalButton.addEventListener('click', resumeScanning);

        // FUNGSI BARU UNTUK MENANGANI KONFIRMASI
        function handleKonfirmasi(metode) {
            if (currentTagihanId) {
                statusMessage.innerHTML = `<span class="text-blue-500">Memproses pembayaran ${metode}...</span>`;
                konfirmasiModal.classList.add('hidden'); // Tutup modal saat loading

                fetch('/petugas/scanner/konfirmasi', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: JSON.stringify({ 
                        tagihan_id: currentTagihanId,
                        metode: metode // Kirim 'cash' atau 'transfer'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        statusMessage.innerHTML = `<span class="text-green-500">${data.message}</span>`;
                    } else {
                        statusMessage.innerHTML = `<span class="text-red-500">Error: ${data.message}</span>`;
                    }
                    setTimeout(resumeScanning, 2000);
                })
                .catch(error => {
                    statusMessage.innerHTML = `<span class="text-red-500">Gagal terhubung ke server.</span>`;
                    setTimeout(resumeScanning, 2000);
                });
            }
        }

        // Event listener untuk tombol 'Cash'
        cashButton.addEventListener('click', () => {
            handleKonfirmasi('cash');
        });

        // Event listener untuk tombol 'Transfer'
        transferButton.addEventListener('click', () => {
            handleKonfirmasi('transfer');
        });
    });
</script>
<?= $this->endSection() ?>