<?php
require_once '../includes/config.php';

// Pengecekan login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Konfirmasi Donasi";

// --- LOGIKA AKSI (ACC ATAU TOLAK) ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id_donasi'])) {
    require_valid_csrf();
    $id_donasi = (int)$_POST['id_donasi'];
    $action = clean_text($_POST['action'] ?? '', 20);
    
    if ($action === 'acc') {
    $mysqli->begin_transaction();
    try {
        // Ambil detail donasi untuk notifikasi dan update program
        $stmt_get = $mysqli->prepare("SELECT nominal, id_program, nama_donatur, invoice_id FROM donasi WHERE id = ?");
        $stmt_get->bind_param("i", $id_donasi);
        $stmt_get->execute();
        $donasi = $stmt_get->get_result()->fetch_assoc();
        
        // Update donasi terkumpul di program jika ada
        if($donasi && $donasi['id_program']){
            $stmt_prog = $mysqli->prepare("UPDATE program SET donasi_terkumpul = donasi_terkumpul + ? WHERE id = ?");
            $stmt_prog->bind_param("di", $donasi['nominal'], $donasi['id_program']);
            $stmt_prog->execute();
        }

        // Update status donasi menjadi 'Selesai'
        $stmt_update = $mysqli->prepare("UPDATE donasi SET status = 'Selesai' WHERE id = ?");
        $stmt_update->bind_param("i", $id_donasi);
        $stmt_update->execute();
        
        $mysqli->commit();
        $_SESSION['success_message'] = "Donasi berhasil dikonfirmasi.";

        // Kirim Notifikasi WhatsApp ke Admin
        if ($donasi) {
            $pesan_notifikasi = "✅ *Donasi Dikonfirmasi*\n\n" .
                                "Anda telah berhasil mengonfirmasi donasi:\n\n" .
                                "*Invoice ID:* " . $donasi['invoice_id'] . "\n" .
                                "*Nama Donatur:* " . $donasi['nama_donatur'] . "\n" .
                                "*Nominal:* Rp " . number_format($donasi['nominal'], 0, ',', '.');
            kirimNotifikasiWA(ADMIN_WA_NUMBER, $pesan_notifikasi);
        }

    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error_message'] = "Gagal mengonfirmasi donasi.";
    }
    header("Location: konfirmasi_donasi.php");
    exit();
    }
}

// 2. Proses Tolak Donasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action ?? '') === 'tolak' && $id_donasi > 0) {
    $stmt = $mysqli->prepare("UPDATE donasi SET status = 'Dibatalkan' WHERE id = ?");
    $stmt->bind_param("i", $id_donasi);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Donasi telah ditolak/dibatalkan.";
    } else {
        $_SESSION['error_message'] = "Gagal menolak donasi.";
    }
    header("Location: konfirmasi_donasi.php");
    exit();
}


// Ambil data donasi yang menunggu konfirmasi
$result_pending = $mysqli->query("SELECT * FROM donasi WHERE status = 'Menunggu Konfirmasi' ORDER BY created_at ASC");

require_once 'templates/header_admin.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1 class="text-2xl font-bold text-dark-text"><?php echo $page_title; ?></h1>
    </div>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert-success">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="content-card mt-6">
        <div class="table-wrapper">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Donatur</th>
                        <th scope="col" class="px-6 py-3 text-right">Nominal</th>
                        <th scope="col" class="px-6 py-3 text-center">Bukti</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_pending && $result_pending->num_rows > 0): ?>
                    <?php while($donasi = $result_pending->fetch_assoc()): ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-dark-text">
                                <?php echo htmlspecialchars($donasi['nama_donatur']); ?></p>
                            <p class="text-xs">Inv: <?php echo htmlspecialchars($donasi['invoice_id']); ?> |
                                <?php echo date('d M Y, H:i', strtotime($donasi['created_at'])); ?></p>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold text-green-600">Rp
                            <?php echo number_format($donasi['nominal'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4 text-center">
                            <button type="button" class="btn-secondary" data-modal-toggle="buktiModal"
                                data-bukti-img="../assets/uploads/bukti/<?php echo htmlspecialchars($donasi['bukti_pembayaran']); ?>">
                                Lihat
                            </button>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <form action="konfirmasi_donasi.php" method="POST" onsubmit="return confirm('Anda yakin ingin menyetujui donasi ini?');">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id_donasi" value="<?php echo $donasi['id']; ?>">
                                    <input type="hidden" name="action" value="acc">
                                    <button type="submit" class="btn-icon bg-green-100 text-green-600 hover:bg-green-200" title="Setujui"><i
                                            class="bi bi-check-lg"></i></button>
                                </form>
                                <form action="konfirmasi_donasi.php" method="POST" onsubmit="return confirm('Anda yakin ingin menolak donasi ini?');">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id_donasi" value="<?php echo $donasi['id']; ?>">
                                    <input type="hidden" name="action" value="tolak">
                                    <button type="submit" class="btn-icon bg-red-100 text-red-600 hover:bg-red-200" title="Tolak"><i
                                            class="bi bi-x-lg"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada donasi yang menunggu
                            konfirmasi.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Bukti Pembayaran (Tailwind Style) -->
<div id="buktiModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" id="buktiModalBackdrop"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Panel -->
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Bukti Pembayaran</h3>
                        <div class="mt-2 flex justify-center bg-gray-100 rounded-lg p-2">
                            <img id="gambarBukti" src="" class="max-h-[70vh] w-auto rounded-md shadow-sm object-contain" alt="Bukti Pembayaran">
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <a id="downloadBukti" href="#" download class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                    <i class="bi bi-download mr-2"></i> Download
                </a>
                <button type="button" id="closeBuktiModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const buktiModal = document.getElementById('buktiModal');
    const gambarBukti = document.getElementById('gambarBukti');
    const downloadBukti = document.getElementById('downloadBukti');
    const closeBuktiModal = document.getElementById('closeBuktiModal');
    const buktiModalBackdrop = document.getElementById('buktiModalBackdrop');

    const modalToggles = document.querySelectorAll('[data-modal-toggle]');
    modalToggles.forEach(button => {
        button.addEventListener('click', () => {
            const modalId = button.getAttribute('data-modal-toggle');
            if (modalId === 'buktiModal') {
                const imageUrl = button.getAttribute('data-bukti-img');
                if (imageUrl) {
                    gambarBukti.src = imageUrl;
                    downloadBukti.href = imageUrl;
                    buktiModal.classList.remove('hidden');
                }
            }
        });
    });

    function closeModal() {
        buktiModal.classList.add('hidden');
        gambarBukti.src = '';
    }

    if (closeBuktiModal) closeBuktiModal.addEventListener('click', closeModal);
    if (buktiModalBackdrop) buktiModalBackdrop.addEventListener('click', closeModal);
    
    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape" && !buktiModal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>

<?php require_once 'templates/footer_admin.php'; ?>
