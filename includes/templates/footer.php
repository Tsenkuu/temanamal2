<!-- Footer Section -->
<footer id="kontak"
    class="site-footer text-dark-text pt-12 pb-28 md:pb-8 px-4 md:px-8 mt-auto relative">
    <style>
        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 0.5rem); /* 0.5rem as fallback */
        }
    </style>
    
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-8 mb-8">
        <!-- Kolom Informasi Kontak -->
        <div class="md:col-span-5">
            <div class="flex items-center gap-2 mb-4">
                <img src="<?php echo BASE_URL; ?>/assets/images/logo.png" alt="Logo" class="h-10">
                <span class="text-xl font-bold text-dark-text">Teman Amal</span>
            </div>
            <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                Lembaga Amil Zakat Nasional yang berkhidmat dalam pemberdayaan masyarakat melalui pendayagunaan dana zakat, infaq, wakaf dan dana kedermawanan lainnya.
            </p>
            <div class="space-y-2 text-sm text-gray-600">
                <p class="flex items-start gap-2">
                    <i class="bi bi-geo-alt-fill text-primary-orange mt-1"></i>
                    <span>Jl. Ade Irma Suryani No.16, Sembung, Kec. Tulungagung, Kabupaten Tulungagung, Jawa Timur 66219</span>
                </p>
                <p class="flex items-center gap-2">
                    <i class="bi bi-whatsapp text-primary-orange"></i>
                    <span>0821-2599-1199 (Admin Lazismu)</span>
                </p>
                <p class="flex items-center gap-2">
                    <i class="bi bi-envelope-fill text-primary-orange"></i>
                    <span>lazismutag@gmail.com</span>
                </p>
            </div>
        </div>

        <!-- Kolom Navigasi Cepat -->
        <div class="md:col-span-3 md:col-start-7">
            <h5 class="text-lg font-bold mb-4 text-dark-text">Tautan Penting</h5>
            <ul class="space-y-2 text-sm">
                <li><a href="<?php echo BASE_URL; ?>/program"
                        class="text-gray-600 hover:text-primary-orange transition">Program Donasi</a></li>
                <li><a href="<?php echo BASE_URL; ?>/berita"
                        class="text-gray-600 hover:text-primary-orange transition">Berita Terkini</a></li>
                <li><a href="<?php echo BASE_URL; ?>/kalkulator_zakat"
                        class="text-gray-600 hover:text-primary-orange transition">Kalkulator Zakat</a></li>
                <li><a href="<?php echo BASE_URL; ?>/laporan"
                        class="text-gray-600 hover:text-primary-orange transition">Laporan Keuangan</a></li>
            </ul>
        </div>

        <!-- Kolom Dukungan -->
        <div class="md:col-span-3">
            <h5 class="text-lg font-bold mb-4 text-dark-text">Dukungan</h5>
            <ul class="space-y-2 text-sm">
                <li><a href="<?php echo BASE_URL; ?>/donasi"
                        class="text-gray-600 hover:text-primary-orange transition">Cara Donasi</a></li>
                <li><a href="<?php echo BASE_URL; ?>/login"
                        class="text-gray-600 hover:text-primary-orange transition">Masuk Akun</a></li>
                <li><a href="<?php echo BASE_URL; ?>/register.php"
                        class="text-gray-600 hover:text-primary-orange transition">Daftar Donatur</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-gray-100 pt-6 mt-8">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 text-center md:text-left">&copy; <span id="current-year"></span> Lazismu Tulungagung. Memberi untuk Negeri.</p>
            
            <!-- Social Media Icons -->
            <div class="flex space-x-4">
                <a href="https://www.facebook.com/lazismukabtulungagung/" class="text-gray-400 hover:text-blue-600 transition" aria-label="Facebook">
                    <i class="bi bi-facebook text-xl"></i>
                </a>
                <a href="https://www.instagram.com/lazismu.tulungagung/" class="text-gray-400 hover:text-pink-600 transition" aria-label="Instagram">
                    <i class="bi bi-instagram text-xl"></i>
                </a>
                <a href="https://www.youtube.com/@lazismutulungagung" class="text-gray-400 hover:text-red-600 transition" aria-label="YouTube">
                    <i class="bi bi-youtube text-xl"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- [DIUBAH] Bottom Navigation Bar (Mobile Only) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-gray-200 z-50 flex justify-around items-center px-2 py-2 lg:hidden shadow-[0_-4px_20px_rgba(0,0,0,0.08)] pb-safe">
        <a href="<?php echo BASE_URL; ?>/" class="flex flex-col items-center text-gray-500 hover:text-primary-green transition w-1/5 <?php echo ($current_path == '/' || $current_path == '/index.php') ? 'text-primary-green' : ''; ?>">
            <i class="bi bi-house-door<?php echo ($current_path == '/' || $current_path == '/index.php') ? '-fill' : ''; ?> text-2xl"></i>
            <span class="text-[10px] font-medium">Beranda</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/program" class="flex flex-col items-center text-gray-500 hover:text-primary-green transition w-1/5 <?php echo (strpos($current_path, '/program') === 0) ? 'text-primary-green' : ''; ?>">
            <i class="bi bi-grid<?php echo (strpos($current_path, '/program') === 0) ? '-fill' : ''; ?> text-2xl"></i>
            <span class="text-[10px] font-medium">Program</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/donasi" class="flex flex-col items-center justify-center relative -top-4 group w-1/5">
            <div class="bg-primary-orange text-white rounded-full p-4 shadow-lg shadow-orange-200 border-4 border-white group-hover:scale-110 transition-transform">
                <i class="bi bi-heart-fill text-2xl"></i>
            </div>
            <span class="text-[10px] font-bold text-primary-orange mt-1">Donasi</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/personalia.php" class="flex flex-col items-center text-gray-500 hover:text-primary-green transition w-1/5 <?php echo (strpos($current_path, '/personalia.php') === 0) ? 'text-primary-green' : ''; ?>">
            <i class="bi bi-people<?php echo (strpos($current_path, '/personalia.php') === 0) ? '-fill' : ''; ?> text-2xl"></i>
            <span class="text-[10px] font-medium">Personalia</span>
        </a>
        <a href="<?php echo BASE_URL; ?>/kalkulator_zakat.php" class="flex flex-col items-center text-gray-500 hover:text-primary-green transition w-1/5 <?php echo (strpos($current_path, '/kalkulator_zakat.php') === 0) ? 'text-primary-green' : ''; ?>">
            <i class="bi bi-calculator<?php echo (strpos($current_path, '/kalkulator_zakat.php') === 0) ? '-fill' : ''; ?> text-2xl"></i>
            <span class="text-[10px] font-medium">Zakat</span>
        </a>
    </nav>
</footer>

<!-- FLOATING ACTION BUTTONS -->
<div class="fab-container">
    <!-- Tombol History -->
    <button id="fab-history" class="fab-btn" title="Riwayat Donasi">
        <i class="bi bi-clock-history"></i>
    </button>
    
    <!-- Tombol Pesan -->
    <button id="fab-chat" class="fab-btn" title="Tanya Admin">
        <i class="bi bi-chat-dots-fill"></i>
    </button>
</div>
<?php require_once 'chat_modal.php'; ?>
<!-- MODAL HISTORY -->
<div id="modal-history" class="fab-modal hidden">
    <div class="fab-modal-content" >
        <div class="fab-header">
            <h3>Riwayat Donasi Anda</h3>
            <button class="close-fab">&times;</button>
        </div>
        <div class="fab-body" id="history-content">
            <div class="text-center py-4">
                <div class="spinner-border text-primary-orange" role="status"></div>
                <p class="text-sm text-gray-500 mt-2">Memuat riwayat...</p>
            </div>
        </div>
    </div>
</div>


<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/floating-button.css">
<script src="<?php echo BASE_URL; ?>/assets/js/floating-button.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const yearEl = document.getElementById('current-year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }
});
</script>
</body>

</html>
