<?php
// Menentukan grup mana yang aktif berdasarkan judul halaman
$active_group = '';
$page_groups = [
    'donasi' => ['Konfirmasi Donasi', 'Riwayat Donasi', 'Laporan & Impor Data'],
    'konten' => ['Kelola Program Donasi', 'Kelola Berita', 'Kelola Dokumentasi Kegiatan', 'Kelola Majalah', 'Kelola Slider Halaman Depan', 'Kelola Komentar'],
    'kotak' => ['Kelola Kotak Infak', 'Penugasan Amil', 'Riwayat Pengambilan Kotak Infak', 'Peta Navigasi Kotak Infak'],
    'manajemen' => ['Kelola Amil', 'Kelola Donatur & Blast WA', 'Kelola Metode Pembayaran'],
    'sistem' => ['Pengaturan Website', 'Statistik', 'Ganti Password']
];

foreach ($page_groups as $group => $titles) {
    if (in_array($page_title, $titles)) {
        $active_group = $group;
        break;
    }
}
?>
<nav id="sidebar" class="sidebar flex flex-col bg-white h-full shadow-sm">
    <!-- Mobile Header with Close Button -->
    <div class="flex items-center justify-between p-4 border-b lg:hidden">
        <span class="font-bold text-gray-700">Menu</span>
        <button id="close-sidebar-btn" class="text-gray-500 hover:text-gray-700 transition-colors" aria-label="Tutup menu">
            <i class="bi bi-x-lg text-xl"></i>
        </button>
    </div>
    
    <!-- Logo Area (Desktop) -->
    <div class="p-4 lg:p-6 border-b hidden lg:block">
        <div class="flex items-center gap-3">
            <img src="../assets/images/logo.png" alt="Logo" class="h-8 w-auto">
            <span class="font-bold text-lg text-gray-800">Admin Panel</span>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto py-4 px-3">
        <ul class="space-y-2">
            <li>
                <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?php echo ($page_title == 'Dashboard Admin') ? 'bg-orange-50 text-primary-orange font-semibold border-r-4 border-primary-orange' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'; ?>">
                    <i class="bi bi-speedometer2 text-lg w-6 text-center"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Group: Donasi -->
            <li class="group-item" data-group="donasi">
                <button type="button" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors" data-group-toggle="donasi" aria-expanded="<?php echo ($active_group == 'donasi') ? 'true' : 'false'; ?>">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-wallet2 text-lg w-6 text-center"></i>
                        <span class="font-medium">Donasi</span>
                    </div>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300 <?php echo ($active_group == 'donasi') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <ul id="submenu-donasi" class="submenu overflow-hidden transition-all duration-300" style="<?php echo ($active_group == 'donasi') ? 'max-height: ' . (3 * 40) . 'px' : 'max-height: 0px'; ?>" aria-hidden="<?php echo ($active_group == 'donasi') ? 'false' : 'true'; ?>">
                    <li class="mt-1 space-y-1 pl-9">
                        <a href="konfirmasi_donasi.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Konfirmasi Donasi') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Konfirmasi Donasi</a>
                        <a href="riwayat_donasi.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Riwayat Donasi') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Riwayat Donasi</a>
                        <a href="kelola_laporan.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Laporan & Impor Data') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Laporan & Impor</a>
                    </li>
                </ul>
            </li>

            <!-- Group: Program & Konten -->
            <li class="group-item" data-group="konten">
                <button type="button" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors" data-group-toggle="konten" aria-expanded="<?php echo ($active_group == 'konten') ? 'true' : 'false'; ?>">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-journal-richtext text-lg w-6 text-center"></i>
                        <span class="font-medium">Program & Konten</span>
                    </div>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300 <?php echo ($active_group == 'konten') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <ul id="submenu-konten" class="submenu overflow-hidden transition-all duration-300" style="<?php echo ($active_group == 'konten') ? 'max-height: ' . (6 * 40) . 'px' : 'max-height: 0px'; ?>" aria-hidden="<?php echo ($active_group == 'konten') ? 'false' : 'true'; ?>">
                    <li class="mt-1 space-y-1 pl-9">
                        <a href="kelola_program.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Program Donasi') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Program Donasi</a>
                        <a href="kelola_berita.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Berita') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Berita & Artikel</a>
                        <a href="kelola_dokumentasi.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Dokumentasi Kegiatan') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Dokumentasi</a>
                        <a href="kelola_majalah.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Majalah') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Majalah</a>
                        <a href="kelola_slider.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Slider Halaman Depan') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Slider Depan</a>
                        <a href="kelola_komentar.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Komentar') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Komentar</a>
                    </li>
                </ul>
            </li>

            <!-- Group: Kotak Infak -->
            <li class="group-item" data-group="kotak">
                <button type="button" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors" data-group-toggle="kotak" aria-expanded="<?php echo ($active_group == 'kotak') ? 'true' : 'false'; ?>">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-box-seam text-lg w-6 text-center"></i>
                        <span class="font-medium">Kotak Infak</span>
                    </div>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300 <?php echo ($active_group == 'kotak') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <ul id="submenu-kotak" class="submenu overflow-hidden transition-all duration-300" style="<?php echo ($active_group == 'kotak') ? 'max-height: ' . (4 * 40) . 'px' : 'max-height: 0px'; ?>" aria-hidden="<?php echo ($active_group == 'kotak') ? 'false' : 'true'; ?>">
                    <li class="mt-1 space-y-1 pl-9">
                        <a href="kelola_kotak_infak.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Kotak Infak') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Data Kotak</a>
                        <a href="kelola_tugas.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Penugasan Amil') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Penugasan</a>
                        <a href="riwayat_pengambilan.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Riwayat Pengambilan Kotak Infak') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Riwayat Ambil</a>
                        <a href="peta_kotak_infak.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Peta Navigasi Kotak Infak') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Peta Sebaran</a>
                    </li>
                </ul>
            </li>

            <!-- Group: Manajemen -->
            <li class="group-item" data-group="manajemen">
                <button type="button" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors" data-group-toggle="manajemen" aria-expanded="<?php echo ($active_group == 'manajemen') ? 'true' : 'false'; ?>">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-people text-lg w-6 text-center"></i>
                        <span class="font-medium">Manajemen</span>
                    </div>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300 <?php echo ($active_group == 'manajemen') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <ul id="submenu-manajemen" class="submenu overflow-hidden transition-all duration-300" style="<?php echo ($active_group == 'manajemen') ? 'max-height: ' . (3 * 40) . 'px' : 'max-height: 0px'; ?>" aria-hidden="<?php echo ($active_group == 'manajemen') ? 'false' : 'true'; ?>">
                    <li class="mt-1 space-y-1 pl-9">
                        <a href="kelola_amil.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Amil') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Data Amil</a>
                        <a href="kelola_user.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Donatur & Blast WA') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">User & Blast WA</a>
                        <a href="kelola_pembayaran.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Kelola Metode Pembayaran') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Metode Bayar</a>
                    </li>
                </ul>
            </li>

            <!-- Group: Sistem -->
            <li class="group-item" data-group="sistem">
                <button type="button" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors" data-group-toggle="sistem" aria-expanded="<?php echo ($active_group == 'sistem') ? 'true' : 'false'; ?>">
                    <div class="flex items-center gap-3">
                        <i class="bi bi-gear text-lg w-6 text-center"></i>
                        <span class="font-medium">Sistem</span>
                    </div>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300 <?php echo ($active_group == 'sistem') ? 'rotate-180' : ''; ?>"></i>
                </button>
                <ul id="submenu-sistem" class="submenu overflow-hidden transition-all duration-300" style="<?php echo ($active_group == 'sistem') ? 'max-height: ' . (3 * 40) . 'px' : 'max-height: 0px'; ?>" aria-hidden="<?php echo ($active_group == 'sistem') ? 'false' : 'true'; ?>">
                    <li class="mt-1 space-y-1 pl-9">
                        <a href="pengaturan.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Pengaturan Website') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Pengaturan</a>
                        <a href="statistik.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Statistik') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Statistik</a>
                        <a href="ganti_sandi.php" class="block px-3 py-2 rounded-lg text-sm transition-colors <?php echo ($page_title == 'Ganti Password') ? 'text-primary-orange font-semibold bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'; ?>">Ganti Password</a>
                    </li>
                </ul>
            </li>

            <li class="pt-4 mt-4 border-t">
                <a href="../logout.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-600 hover:bg-red-50 transition-colors font-medium">
                    <i class="bi bi-box-arrow-right text-lg w-6 text-center"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<script>
// JavaScript untuk toggle submenu dengan toggle penutupan
document.addEventListener('DOMContentLoaded', function() {
    const groupButtons = document.querySelectorAll('[data-group-toggle]');
    const submenus = document.querySelectorAll('.submenu');
    
    // Inisialisasi state awal berdasarkan PHP
    groupButtons.forEach(button => {
        const group = button.getAttribute('data-group-toggle');
        const submenu = document.getElementById(`submenu-${group}`);
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        
        if (!isExpanded && submenu.style.maxHeight !== '0px' && submenu.style.maxHeight) {
            submenu.style.maxHeight = '0px';
        }
    });
    
    // Fungsi untuk menutup semua submenu
    function closeAllSubmenus(exceptGroup = null) {
        groupButtons.forEach(btn => {
            const group = btn.getAttribute('data-group-toggle');
            if (exceptGroup && group === exceptGroup) return;
            
            const submenu = document.getElementById(`submenu-${group}`);
            const icon = btn.querySelector('.bi-chevron-down');
            
            if (submenu.style.maxHeight && submenu.style.maxHeight !== '0px') {
                submenu.style.maxHeight = '0px';
                submenu.setAttribute('aria-hidden', 'true');
                btn.setAttribute('aria-expanded', 'false');
                icon.classList.remove('rotate-180');
            }
        });
    }
    
    // Event listener untuk setiap tombol grup
    groupButtons.forEach(button => {
        button.addEventListener('click', function() {
            const group = this.getAttribute('data-group-toggle');
            const submenu = document.getElementById(`submenu-${group}`);
            const icon = this.querySelector('.bi-chevron-down');
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Tutup semua submenu lainnya
            closeAllSubmenus(group);
            
            // Toggle submenu saat ini
            if (isExpanded) {
                // Jika sedang terbuka, tutup
                submenu.style.maxHeight = '0px';
                submenu.setAttribute('aria-hidden', 'true');
                this.setAttribute('aria-expanded', 'false');
                icon.classList.remove('rotate-180');
            } else {
                // Jika tertutup, buka
                const itemHeight = 40; // perkiraan tinggi setiap item
                const itemCount = submenu.querySelectorAll('a').length;
                submenu.style.maxHeight = (itemCount * itemHeight) + 'px';
                submenu.setAttribute('aria-hidden', 'false');
                this.setAttribute('aria-expanded', 'true');
                icon.classList.add('rotate-180');
            }
        });
    });
    
    // Close sidebar button for mobile
    const closeBtn = document.getElementById('close-sidebar-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.add('-translate-x-full');
        });
    }
    
    // Tutup submenu saat klik di luar (opsional)
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.group-item') && !event.target.closest('#sidebar')) {
            closeAllSubmenus();
        }
    });
});
</script>